# HumHub - Module Coding Standards

Central repository for **code quality**, **Rector rules**, and **developer tooling** used across all **HumHub modules**.

## Installation

### Composer 

To create a initial Composer config:

```bash
composer init \
  --name="humhub/example-basic" \
  --type="humhub-module" \
  --no-interaction

composer config platform.php 8.2
```

After the `composer.json` file has been created:

```bash
composer config repositories.humhub-module-coding-standards vcs https://github.com/humhub/module-coding-standards.git
composer require --dev humhub/module-coding-standards:dev-main
composer config scripts.rector "vendor/bin/rector process --config=vendor/humhub/module-coding-standards/rector.php"
composer config scripts.fixer "vendor/bin/php-cs-fixer fix --config=vendor/humhub/module-coding-standards/php-cs-fixer.php"
```

Example of a minimal `composer.json`:

```yaml
{
  "name": "humhub/example-basic",
  "type": "humhub-module",
  "config": {
    "platform": {
      "php": "8.2"
    }
  },
  "repositories": {
    "humhub-module-coding-standards": {
      "type": "vcs",
      "url": "https://github.com/humhub/module-coding-standards.git"
    }
  },
  "require-dev": {
    "humhub/module-coding-standards": "dev-main"
  },
  "scripts": {
    "rector": "vendor/bin/rector process --config=vendor/humhub/module-coding-standards/rector.php",
    "fixer": "vendor/bin/php-cs-fixer fix --config=vendor/humhub/module-coding-standards/php-cs-fixer.php
  }
}
```

> Hint: Make sure to always commit the `composer.lock` as well.

### Install Workflows

The predefined workflows from the `workflows` folder should be copied to the `.github/workflows` folder in the module. 

| Workflow                | Description                                                                            |
|-------------------------|----------------------------------------------------------------------------------------|
| php-cs-fixer            | PHP CS Fixer runs automatically on commits to the `master` or `develop` branch.        |
| rector-auto-pr          | Automatic weekly Rector run with additional HumHub-specific adjustments. Creates a PR. |
| codeception-master      | Codeception tests against the HumHub core `master` branch                              |  
| codeception-develop     | Codeception tests against the HumHub core `develop` branch                             |  
| codeception-next        | Codeception tests against the HumHub core `next` branch                                |  
| codeception-min-version | Codeception tests against the HumHub minimum version defined in `module.json`          |  
| marketplace-upload      | On GitHub Module Releases, a module version is uploaded to the Marketplace.            |  
| a11y                    | Accessibility checks (axe-core, WCAG 2.2 A/AA) of the core and the module's pages      |  
| vue-build               | Checks that the committed Vue bundle is what the core's build makes of `vue/`          |  

> Note: Some workflows require additional configuration. e.g. Codeception enable REST API

> Note: `a11y` calls the workflow of the HumHub core (`develop` branch, `core-ref` for another one), which enables the
> module and checks its `pages` along with the core pages, in the light and dark mode, with and without high contrast.
> It reports new violations in the job summary and does not fail for now. See `docs/develop/intro-testing.md` of the
> core, section "Accessibility checks".

> Note: `vue-build` is for modules with Vue sources (`vue/`). It builds the module with the build of the HumHub core
> (`develop` branch, `humhub-branch` for another one) and fails when the committed `resources/js/humhub.<id>.vue.js`,
> its sourcemap or its manifest differ. Build in a checkout of the same core branch (`npm ci`, then
> `grunt build-vue --module=<path of the module>`). See `docs/develop/ui-js-vuejs-build.md` of the core.

> Note: On the weekly scheduled runs (and manual dispatches), the `codeception-master`, `codeception-develop` and
> `codeception-next` workflows additionally test the module's `develop` branch if one exists. Combinations outside
> the develop branch's `humhub.minVersion`/`maxVersion` are skipped automatically.