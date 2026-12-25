# CampusLab — BCSL504 Web Technology Lab, Assignment 2

This workshop registration demo displays each successful application as a printable slip. It does not write to a database, email the applicant, or reserve a real seat.

## Run locally

With PHP 8.2+ and mbstring installed, run the following from the repository root.

```sh
php -S 127.0.0.1:8012 -t public router.php
```

Open [the form](http://127.0.0.1:8012/) and use Ctrl+C in the terminal to stop the server. Opening the HTML file directly or running the portfolio’s Node server will not process the PHP submission.

## Deploy with Vercel

1. In [Vercel](https://vercel.com/new), create a new project and import [RushilSkywalker/wtlab2](https://github.com/RushilSkywalker/wtlab2).
2. Leave **Root Directory** at the repository root (`./`), where `vercel.json`, `api/` and `public/` sit together.
3. Use the **Other** framework preset. Leave the build and install commands unset. The included vercel.json specifies public as the static output directory and configures api/register.php as a PHP function. No environment variables are needed.
4. Deploy and submit a sample registration on the resulting URL. A successful test shows all eight values and a Print / Save PDF button.

The project root must contain both api and public. Choosing public as the project root would exclude the PHP function. For a single-project deployment from the extracted source, you can also run `npx vercel --prod` inside the directory containing vercel.json and choose a new project.

[Vercel root directory instructions](https://vercel.com/docs/monorepos) · [PHP community runtime](https://github.com/vercel-community/php)

## How the application works

- **HTML** in public/index.html provides a POST form with labelled inputs, dropdowns, radio buttons and a submit button.
- **CSS** in public/style.css adapts the layout for desktop, phone and paper. The print stylesheet hides the action buttons.
- **JavaScript and jQuery** in public/registration.js validate entries, show inline corrections, focus the first invalid control and handle the help dialog. The print button calls window.print().
- **PHP** in api/register.php reads the POST fields, checks formats and allowed choices, and uses htmlspecialchars to display each value safely. Empty or invalid requests get an error page with status 422. Only a valid submission returns a registration slip.
- **router.php** maps the form submission to PHP during local development. Vercel handles this through the community runtime pinned in vercel.json.

## Quick demo

Try submitting the empty form first. Then use a sample such as Asha Rao, 1RF24CS001, asha@example.com, 9876501234, Example College, 3rd year, Web Development and Online. Confirm that the receipt matches the input. Use Print / Save PDF to open the browser’s print dialog or New registration to return to a blank form.

## Assets

jQuery 3.7.1 (MIT) and DM Sans (SIL Open Font License) are bundled in public/assets with their licenses. No external font or script service is required.
