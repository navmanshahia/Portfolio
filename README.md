# NAVJOT SINGH MANSHAHIA.
Minimal personal website with a PHP backend, private contact inbox and locally optimized WebP photography. No dependencies or external services required.

## Run locally
PHP 8+ required. Set PORTFOLIO_ADMIN_PASSWORD to a long random password and run `php -S localhost:8000 -t public`.

## Deploy
Set the domain document root to `public`. Keep storage outside the document root and writable by PHP. Configure PORTFOLIO_ADMIN_PASSWORD and enable HTTPS. Contact messages are saved locally, not emailed. Add a privacy notice before launch.
