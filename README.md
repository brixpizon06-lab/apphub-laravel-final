# App Hub Laravel Final Project

App Hub is a Laravel conversion of the provided frontend prototype. It keeps the original core modules and improves the interface for HCI requirements.

## Included Modules

- Authentication demo using name and email
- OTP request and validation through email or phone
- Dashboard with protected access
- Mailbox with inbox, compose, sent mail, search, and preview
- AI chatbot with Laravel backend replies

## How to Run

1. Open this folder in VS Code.
2. Make sure PHP and Composer are installed or use XAMPP PHP.
3. Install dependencies:

```bash
composer install
```

4. Generate the app key if needed:

```bash
php artisan key:generate
```

5. Start Laravel:

```bash
php artisan serve
```

6. Open the local URL shown by Laravel, usually:

```text
http://127.0.0.1:8000
```

## Demo Notes

- OTP is generated per request and displayed on the verification screen for classroom demo purposes.
- Mailbox messages are stored in the current session.
- The AI chatbot uses prepared backend replies because no external AI API key was specified.

## HCI Submission

See `HCI-WRITTEN-ANSWERS.md` for the required HCI principles and user flow explanation.
