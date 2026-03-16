# Automator Sample Integration Plugin

This WordPress plugin demonstrates how to build a custom **App Integration** for [Uncanny Automator](https://automatorplugin.com/) using the latest framework.

## Structure

```
├── automator-sample-integration-plugin.php   # Plugin entry point & file loader
├── load.php                                  # Integration bootstrap
├── sample-integration.php                    # Main integration (extends App_Integration)
├── helpers/
│   ├── sample-app-helpers.php                # Helpers (extends App_Helpers)
│   └── sample-api-caller.php                 # API caller (extends Api_Caller)
├── settings/
│   └── sample-settings.php                   # Settings page (extends App_Integration_Settings)
├── tokens/
│   └── sample-tokens.php                     # Static token definitions
├── actions/
│   └── send-email-sample.php                 # Action (extends App_Action)
├── triggers/
│   ├── post-created-sample.php               # Logged-in trigger (extends App_Trigger)
│   └── anon-comment-submitted.php            # Anonymous trigger (extends App_Trigger)
├── conditions/
│   └── user-email-contains-text.php          # Condition (requires Automator Pro)
└── img/
    └── sample-icon.svg                       # Integration icon
```

## Key Patterns

### App Integration Framework

- **`App_Integration`** — Main integration class with `get_config()`, `setup()`, `load()`, `is_app_connected()`, and `register_hooks()`.
- **`App_Helpers`** — Centralizes credentials management, AJAX handlers, and field configurations.
- **`Api_Caller`** — Handles API requests with automatic credential injection.
- **`App_Action`** / **`App_Trigger`** — Base classes with automatic dependency injection (no `array_shift()` needed).
- **`App_Integration_Settings`** + **`OAuth_App_Integration`** trait — Settings page with built-in OAuth flow, connect/disconnect buttons, and account display.

### Dependency Injection

Dependencies (`helpers`, `api`, `webhooks`) are automatically injected into actions and triggers via the `$this->dependencies` object. Access them directly:

```php
$this->helpers->some_method();
$this->api->api_request( $body );
```

### Token Definitions

Tokens are defined in a dedicated static class (`Sample_Tokens`) to keep triggers and actions clean.

## Documentation

Full documentation: https://developer.automatorplugin.com/create-a-custom-automator-integration/
