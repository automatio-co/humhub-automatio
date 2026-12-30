# Automatio Research for HumHub

Research inside your network. A person asks a question on the page "Research", and the [Automatio](https://automatio.ai) agent searches the web, opens public pages, compares them and answers with its sources. An answer can be saved as a draft post in a space or on the own profile.

- **Research a question.** For example: "Which subsidies can a club in Bavaria get for a new roof?"
- **Write a draft** of a post, from sources the agent opened.
- **Check a text.** Each statement is compared with public sources.
- **Read a page.** The text of one public page, as clean text.

A saved answer is a draft: only its author sees it until it is published.

The module needs an API key of an Automatio account; each question spends credits of that account. New accounts start with 1,000 free credits, without a card. English and German.

![The research page](resources/screen_1.png)

![An answer as a draft post in a space](resources/screen_2.png)

## Set up

1. Download `automatio.zip` from the [releases](https://github.com/automatio-co/humhub-automatio/releases), unpack it in `protected/modules` and enable the module under Administration > Modules. The folder must be named `automatio`.
2. Make an API key at [automatio.ai/integrations](https://automatio.ai/integrations?tab=api-keys), switch on agent runs for it and give it a credit limit.
3. Enter the key in the settings of the module. It is never shown again and never reaches the browser of a member.
4. Administrators may use the page. Give other groups the permission "Research with Automatio" under Administration > Users > Groups.

To keep the key out of the database, put it in `protected/config/common.php`:

```php
return [
    'modules' => ['automatio' => ['apiKey' => '...']],
];
```

## What is sent where

Only the text in the form goes to automatio.ai, nothing else from your network. See the [privacy policy](https://automatio.ai/privacy). An AI writes the answers. Check the sources before you publish.

A task takes from ten seconds to several minutes. The browser asks for the result every few seconds, so no page waits, and a person can leave the page and come back. A person can read only the tasks they started.

Tested in a browser with HumHub 1.19 and 1.18. Questions: support@automatio.ai

MIT licence.
