# Online Application / Registration Form (HTML, CSS, JS, jQuery, PHP)

This is a simple web application where users fill out a registration form and, upon successful submission, the server (PHP) returns a formatted card showing the submitted data. The form is submitted asynchronously using jQuery (AJAX).

## Run locally (requires PHP)

- Install PHP (7.4+). On Windows, the built-in server is easiest.
- From the project folder, run:

```powershell
php -S localhost:8000 -t .
```

- Open http://localhost:8000 in your browser.

## Deploy to a cloud host

### Option A: GitHub Pages (client-side only)
This repo includes a client-only mode (no PHP). To use it:
1. Commit and push these files to a GitHub repo.
2. On GitHub: Settings → Pages → Source = Deploy from a branch → `main` / root.
3. Open the Pages URL. The form will render the result entirely in the browser.

If you need server-side PHP (email/storage), use Option B.

### Option B: 000webhost (PHP)
1. Create an account at https://www.000webhost.com/ and make a new website.
2. Open the File Manager and upload all files from this folder (keep the same structure). Ensure files go under `public_html/`.
3. Visit your site URL to use the form.

### Option C: Render (PHP via GitHub)
1. Push this folder to a new GitHub repository.
2. Create a new Web Service on https://render.com/ and connect the repo.
3. Environment: `Ubuntu`, Start command: `php -S 0.0.0.0:$PORT -t .`
4. Deploy. Render will expose a public URL.

> Tip: If hosting on static platforms (Pages/Netlify/Vercel static), the PHP file is unused; everything works client-side.
