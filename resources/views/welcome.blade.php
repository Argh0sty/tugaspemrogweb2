<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <style>
            * { box-sizing: border-box; }
            body {
                margin: 0;
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
                background: #FDFDFC;
                color: #1b1b18;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 24px;
            }
            .card {
                max-width: 680px;
                width: 100%;
                background: #ffffff;
                border: 1px solid #e3e3e0;
                border-radius: 10px;
                padding: 36px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            }
            .logo {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                font-weight: 700;
                font-size: 22px;
                color: #F53003;
                margin-bottom: 16px;
            }
            h1 {
                font-size: 20px;
                margin: 0 0 8px;
                font-weight: 600;
            }
            p {
                margin: 0 0 20px;
                color: #706f6c;
                font-size: 14px;
                line-height: 1.6;
            }
            .links {
                display: flex;
                gap: 12px;
                flex-wrap: wrap;
            }
            .links a {
                display: inline-block;
                padding: 8px 14px;
                border-radius: 6px;
                font-size: 13px;
                font-weight: 500;
                text-decoration: none;
                border: 1px solid #1b1b18;
                color: #1b1b18;
            }
            .links a.primary {
                background: #1b1b18;
                color: #ffffff;
            }
        </style>
    </head>
    <body>
        <div class="card">
            <div class="logo">Laravel</div>
            <h1>Let's get started</h1>
            <p>
                Laravel has an incredibly rich ecosystem. We suggest starting with the documentation, Laracasts, or exploring your application routes.
            </p>
            <div class="links">
                <a href="https://laravel.com/docs" target="_blank" class="primary">Documentation</a>
                <a href="https://laracasts.com" target="_blank">Laracasts</a>
            </div>
        </div>
    </body>
</html>
