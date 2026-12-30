// Works the module in a real HumHub with a real browser. See .github/workflows/tests.yml.
import assert from "node:assert/strict";
import { chromium } from "playwright";
import { checkDesk } from "../automatio-php/testing/desk-check.mjs";

const base = process.env.SITE ?? "http://127.0.0.1:8080";
const browser = await chromium.launch();
let page;

async function signIn(name) {
  page = await (await browser.newContext({ viewport: { width: 1280, height: 900 } })).newPage();
  page.on("pageerror", (error) => console.log("page error:", error.message.slice(0, 300)));
  await page.goto(`${base}/user/auth/login`);
  await page.locator('input[name="Login[username]"]').fill(name);
  // HumHub 1.19 asks for the password on a second page.
  const secret = page.locator('input[type="password"]').first();
  if (!(await secret.count())) await page.locator('button[type="submit"]').first().click();
  await secret.fill("Test-password-1");
  await secret.press("Enter");
  await page.waitForURL((url) => !url.href.includes("/auth/"));
  await page.waitForLoadState();
  return page;
}

const research = `${base}/automatio/research`;
const desk = `${research}/desk`;

try {
  const admin = await signIn("admin");
  await admin.goto(research);
  await admin.getByText("No Automatio API key is set").waitFor();
  await admin.goto(`${base}/automatio/admin`);
  await admin.locator('input[name="SettingsForm[apiKey]"]').fill("wrong-key");
  await admin.getByRole("button", { name: "Save" }).click();
  await admin.locator(".invalid-feedback, .help-block-error, .errorMessage").filter({ hasText: /\S/ }).first().waitFor();
  await admin.locator('input[name="SettingsForm[apiKey]"]').fill("test-key");
  await admin.getByRole("button", { name: "Save" }).click();
  await admin.locator('input[placeholder^="A key is saved"]').waitFor();
  await admin.waitForTimeout(500);
  await admin.goto(`${base}/automatio/admin`);
  await admin.screenshot({ path: "shots/settings.png" });
  assert.ok(!(await admin.content()).includes("test-key"), "The key is in the settings page");

  // From the menu, without a new load of the page: HumHub changes pages by script.
  const editor = await signIn("editor");
  await editor.goto(`${base}/dashboard`);
  await editor.locator('#topbar a[href*="/automatio/research"], #top-menu-nav a[href*="/automatio/research"], .topbar a[href*="/automatio/research"]').first().click();
  await editor.locator(".automatio-desk__text").waitFor();
  assert.equal(await editor.locator(".automatio-desk__text").count(), 1);
  assert.deepEqual(await editor.locator("#automatio-space option").allInnerTexts(), ["My profile", "Heating team"]);
  await editor.locator("#automatio-space").selectOption({ label: "Heating team" });
  const saved = await checkDesk(editor, { shot: "shots/research.png", save: "Save as draft post" });
  assert.match(saved.message, /Only you see it/);
  assert.ok(!(await editor.content()).includes("test-key"), "The key is in the page");

  await editor.goto(saved.url);
  await editor.getByText("Heating team").first().waitFor();
  await editor.getByText("moves heat instead of making it").first().waitFor();
  await editor.getByText("Draft", { exact: true }).first().waitFor();
  await editor.waitForTimeout(800);
  await editor.screenshot({ path: "shots/draft.png" });

  // A space the person is not in, and a call without the token.
  const token = await editor.locator('meta[name="csrf-token"]').getAttribute("content");
  const post = (who, form, headers = {}) => who.request.post(desk, { form, headers });
  assert.ok((await post(editor, { do: "read", text: "https://example.com" })).status() >= 400);
  const good = await (await post(editor, { do: "read", text: "https://example.com", _csrf: token })).json();
  assert.equal(good.ok, true);
  const asked = await (await post(editor, { do: "ask", kind: "draft", text: "Heat pumps", intent: "a".repeat(32), _csrf: token })).json();
  for (let i = 0; i < 20; i++) {
    const seen = await (await post(editor, { do: "look", ref: asked.ref, _csrf: token })).json();
    if (seen.markdown) break;
    await editor.waitForTimeout(500);
  }
  const wrong = await (await post(editor, { do: "draft", ref: asked.ref, _csrf: token }, { "X-Automatio-Space": "00000000-0000-0000-0000-000000000000" })).json();
  assert.equal(wrong.ok, false);
  assert.match(wrong.message, /may not write/);

  // Somebody without the right: no entry in the menu, no page, no answer.
  const member = await signIn("member");
  await member.goto(`${base}/dashboard`);
  assert.equal(await member.locator('a[href*="/automatio/research"]').count(), 0);
  assert.ok((await member.goto(research)).status() >= 400);
  const other = await member.locator('meta[name="csrf-token"]').getAttribute("content");
  assert.ok((await post(member, { do: "read", text: "https://example.com", _csrf: other })).status() >= 400);
  const draft = await member.goto(saved.url);
  assert.ok(draft.status() >= 400 || !(await member.content()).includes("moves heat"), "Another person sees the draft");

  const outside = await (await browser.newContext()).newPage();
  assert.doesNotMatch(await (await outside.request.post(desk, { form: { do: "read", text: "https://example.com" } })).text(), /for examples/);
  console.log("The module works in HumHub.");
} catch (error) {
  await page?.screenshot({ path: "shots/error.png" }).catch(() => {});
  throw error;
} finally {
  await browser.close();
}
