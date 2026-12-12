# Learning Log — expensetracker

## ▶ Quick Resume

**Last touched: 2026-12-12 · Steps done: 39 / 45**

**Next action:** Ch37 (m7-backup): pg_dump of expensetracker-db on a schedule (cron on the VPS), keep N days, then a real restore drill into a scratch database.
Start the containers first with `docker compose up -d`.

- Roadmap (tick steps here): https://claude.ai/artifact/PH8c84Uc4MvFVBLp718fki
- Lab Notebook (one chapter per lesson): https://claude.ai/artifact/F6kAmWhSbUugQq5ANEEWyp

---

## Why this project

The goal is to learn Symfony by rebuilding the expense tracker from a clean start, then ship it
with the skills from the blog (Docker, GitHub Actions, Postgres, VPS deploy, backups).
Learning comes first, features second.

The old practice code (Symfony 7.4 webapp, UX and Live Components) is kept on the
`old-practice` branch as a reference. To read an old file without switching branch:
`git show old-practice:src/Controller/CategoryController.php`

## How we work

- You type all the app code. Claude teaches and reviews.
- One small lesson per session, 10 to 20 minutes. Each lesson ends with a guess, then you try it.
- Every lesson gets a chapter in the Lab Notebook.
- Log each lesson below as soon as it's done, even if it's only half finished.

## Stack

| Piece | Version | Where |
|---|---|---|
| Symfony | 8.1 | skeleton; packages are added when a lesson needs them |
| PHP | 8.4 | inside the `app` container (your PC has 8.3, which isn't used) |
| Postgres | 16 | the `db` container: `localhost:5433` from your PC, `db:5432` from the app |
| Templates | Twig | no Symfony UX until M9 |

Everyday commands:

```bash
docker compose up -d                          # start
docker compose down                           # stop (data is kept)
docker compose exec app php bin/console ...   # run the console
docker compose exec app composer require ...  # add a package
```

## Roadmap

<details>
<summary>M0 — Fresh start ✅ · M1 — Pages ✅ · M2 — Doctrine ✅ · M3 — Forms &amp; CRUD ✅ · M4 — Users &amp; security ✅</summary>

Old code saved on a branch → minimal Symfony 8.1 skeleton → Docker dev (PHP + Postgres) → this log.
</details>

<details>
<summary>M1–M9 (one milestone at a time, don't read ahead)</summary>

- M1: Pages: routes, controllers, Twig, layouts, links
- M2: Doctrine: entities, migrations, relations
- M3: Forms and CRUD: validation, POST + CSRF delete, flash messages
- M4: Users and security: login, only your own data, voters, roles in the DB
- M5: Dashboard: totals, money done right, balance, filters
- M6: Tests and CI: PHPUnit, functional tests, GitHub Actions
- M7: Ship it: prod image, subdomain + Nginx + HTTPS, migrations on deploy, backups
- M8 (later): Symfony API + Next.js frontend
- M9 (later): Symfony UX (Turbo, Stimulus)
</details>

## Progress Log

_(Newest first. One line per lesson: the date, what happened, and one gap if there is one.)_

- **2026-12-12** — Ch36 (m7-cd): ci.yaml gets `publish` (ghcr.io, only a push to main) + `deploy` (SSH key `expensetracker_deploy`,
  pull → migrate in a `--rm` container → swap → `curl -sf /login`, `concurrency: deploy`). The run for d53b18d is green.
  Gap: e5f4d5d pushed empty TODOs, so deploy removed the live container and started nothing (502). Rescued by hand.
- **2026-12-12** — Ch35 (m7-db): Postgres on the VPS: network `expensetracker`, container `expensetracker-db` (db.env, volume
  `expensetracker_pgdata`, no port), app recreated with `--network`, migrations via `docker exec`, registered + ROLE_ADMIN via psql;
  `/admin` works and the account survived deleting the db container. Gap: quotes in the `--env-file` gave "could not find driver".
- **2026-12-12** — Ch34 (m7-domain): **live at https://expenses.younesslab.xyz** (Let's Encrypt, http→https 301). `when@prod`
  trusted_proxies `private_ranges` + x-forwarded-for/proto, so `/expense` redirects to `https://…/login` and a login POST gets
  past CSRF (500 = no DB yet, expected). `/_profiler` 404. Commit f140b59.
- **2026-12-09** — Ch33 (m7-image): `.dockerignore` + a multi-stage FrankenPHP `Dockerfile` (base → build with
  `composer install --no-dev`, dump-autoload, dump-env, cache:warmup → final as www-data on :8080). 340 MB, `/_profiler` gives a 404
  with the prod error page. Gaps: ignore lines with wrong names (`.Dockerfile.dev`, `/phpunit.xml`) fail silently. Commit c37c80d.
- **2026-11-26** — Ch32 (m6-ci, **M6 done**): `.github/workflows/ci.yaml` runs on push/PR. It uses ubuntu-latest + a
  postgres:16 service, setup-php 8.4 (bcmath, pdo_pgsql), and a real-env `DATABASE_URL` that beats `.env.test`. Steps:
  `composer install` → `audit` → test db create + migrate → phpunit. main (3c4f04e) ✅. The throwaway branch `ci-red`
  ❌ on assertRouteSame, exactly as predicted. Pushed ~60 commits.
- **2026-11-26** — Ch31 (m6-testdb): Symfony 8.1.12 (11 advisories, commit 40fa80e). `DATABASE_URL` goes in `.env.test`
  because `.env.local` is ignored in test. `expensetracker_test` via `--env=test` database:create + migrate. DAMA via its Flex recipe
  (allow-contrib true). `IncomeControllerTest`: `loginUser`, ownership check, and a Next-link regression test with `clickLink` +
  `assertRouteSame`. Bug: forgot the click, so the assertions checked page 1 and two passed by accident. 12 tests, 30 assertions.
  Commit 99124e5.
- **2026-11-26** — Ch30 (m6-functional): `tests/Controller/AccessTest.php`, a WebTestCase where /login is public and a data provider
  checks that 6 private pages redirect anonymous visitors to /login. 10 tests, 19 assertions. Without the class `#[IsGranted]` on
  IncomeController: /income gives a 500 (null user), and /income/create quietly shows the form to anonymous visitors (only my
  extra row caught it). Commit f94ef88.
- **2026-11-25** — Ch29 (m6-unit): installed `symfony/test-pack` (PHPUnit 13.4) and updated Twig to 3.31.1 after `composer audit`
  reported 9 sandbox CVEs. First unit test: `tests/Service/BalanceCalculatorTest.php`, with 3 tests using `createStub` +
  `willReturn` + `assertSame`. Bugs: an E from a typo (`findTotalAmount`, so the stub refused it) and an F from asserting the
  calculator object instead of the return value. Skipped the "break it on purpose" step: whole-number inputs (`'100'`) wouldn't
  catch the float bug. Commit a70c901.
- **2026-11-25** — Ch28 (Part B of m5-filter, **M5 done**): pagination with Doctrine 3.7's `OffsetPaginator` + `Window`
  (`Paginator` is deprecated, which I found by checking Context7 and `vendor/`). Added `int $page = 1` to the DTO, `PER_PAGE`, and the
  nav with `app.request.query.all|merge`. Bugs: `?int $page` gave a 500 on `?page=`; with no tie-breaker, 40 rows showed but only
  32 were different; a second `orderBy` replaced the date sort (fix: `addOrderBy('e.id', 'DESC')`). Then built the income filter +
  pagination solo. Review caught: links pointing to `app_expense_index`, `DATETIME_IMMUTABLE` on a DATE column, and
  `PER_PAGE = 2` committed. Fixed in b44de1c.
- **2026-11-22** — Ch27 (Part A of m5-filter): filters on /expense via a readonly `ExpenseFilter` DTO and
  `#[MapQueryString]` (installed `symfony/serializer`). `findByFilter()` keeps the QueryBuilder in `$qb` and adds an
  `andWhere` only for filters that are set, with the owner check always on. Avoided the empty-month trap (`?month=`
  gives `''`, and Regex skips empty values) with `if ($filter->month)`. Gap: wrote `$to = now()->modify('+1 month')`,
  so every month ran up to Dec 22. Fixed with `$from->modify(...)`. Learned: no clock when the date comes from the
  user, and never `new Clock()` (inject ClockInterface). Verified on scratch: two users, Oct 31 / Nov 1 boundaries, 404s.
- **2026-11-22** — Ch26: this month vs last month. Half-open ranges (`>= first of month`, `< first of next month`)
  mean you never need to know the month's last day and each boundary day lands in exactly one month. Go to the 1st
  *before* `±1 month` (Mar 31 − 1 month = Mar 3). Difference = `new Number(this) - new Number(last)`.
  Gap: thought last month ends "Oct 31" and this month ends "today". Really `to` is the next 1st (Nov 1 / Dec 1).
  Verified on scratch: Oct 30.00 / Nov 7.00 / diff -23.00, plus the empty-month and new-user cases.
- **2026-11-22** — Solo work, reviewed: Category CRUD (`CategoryController`, `CategoryFormType`, templates)
  with `ROLE_USER` on the class and `ROLE_ADMIN` on write actions, plus `is_granted` in Twig. Bug found in review:
  deleting a category that has expenses gave a 500 (foreign key without ON DELETE). Fixed with
  `#[ORM\JoinColumn(onDelete: 'SET NULL')]` plus migration Version20261122144704. Verified: deleting Food left Groceries
  with no category. Lesson: Doctrine writes the rule, Postgres runs it (vs `cascade: ['remove']` in PHP).
  Still open: Create link outside `is_granted`, `UniqueEntity('name')`, link to the show page.
- **2026-11-14** — Ch25: `Income` entity (owner NOT NULL straight away, because the table is new and empty) with a
  full CRUD plus `IncomeVoter` (went beyond the lesson). First service: `final readonly BalanceCalculator`
  (autowired repositories, `Number` subtraction), and the dashboard shows an exact balance.
  Gaps found in review, all fixed: delete without `flush()` (the flash lied and the row stayed), show passed
  `incomes` but the template used `income` (500), `receivedAt` was a TIMESTAMP (Ch10 trap again, fixed by a
  new migration), and copy-pasted `income.category` lines.
- **2026-11-14** — Ch24: money. Floats lie (`0.1+0.2 != 0.3`, `(int)(0.29*100)` = 28). DECIMAL comes back as a
  string on purpose. Added `bcmath` to Dockerfile.dev plus `ext-bcmath` in composer.json, and tried `bcadd` and
  `BcMath\Number` (PHP 8.4). The dashboard got a share % column computed with Number. Learned that BCMath is
  for money arithmetic, while a display-only percentage could be a float; kept the Number version.
- **2026-11-14** — Ch23: `/dashboard` with `findTotalsByCategory(User)`, using `leftJoin` + `COALESCE(c.name,
  'No category')` + `SUM` + `groupBy('c.id, c.name')` + `getArrayResult()`. The rows add up to the total.
  Gap found in review, fixed: no `#[IsGranted]`, so a logged-out visitor got a 500 (`getUser()` null into a
  `User` parameter). Learned: COALESCE on SUM is only needed without GROUP BY.
- **2026-11-14** — Ch22: roles live in the DB (`UPDATE "user" SET roles = '["ROLE_ADMIN"]'`), with no
  hard-coded email. `AdminController` `/admin` behind `#[IsGranted('ROLE_ADMIN')]`, an `is_granted` Admin link in
  the header, and `role_hierarchy ROLE_ADMIN: ROLE_USER`. Saw that a role change logs the session out.
  Learned: `getRoles()` (what you have) ≠ `role_hierarchy` (used only when checking).
  Gap found in review, fixed: the link used `app_admin_index` while the route was `app_admin`. That was a
  500 for admins only, which the logged-out curl check can't see, so click through as admin and as a user
  before committing (tests in M6). Still open, cosmetic: the admin list has no `<ul>`/`<h1>`. **M4 complete.**
- **2026-11-14** — Ch21: `ExpenseVoter` (`EXPENSE_VIEW/EDIT/DELETE`, rule: `getOwner() === $user`), plus
  `#[IsGranted(…, subject: 'expense')]` on show, edit and delete. The other user now gets a 403. The IDOR is closed.
  Gaps hit and fixed: the maker's switch returned false for everyone, and `show(int $id)` gave
  "Could not find the subject" (the attribute runs before the body, so the subject must be an argument).
- **2026-11-14** — Ch20: `Expense.owner` ManyToOne User. Migration 1 added the column as nullable,
  `UPDATE` gave the old rows owner 1, and migration 2 set it NOT NULL. `#[IsGranted('ROLE_USER')]` on
  ExpenseController, the list and `findTotalAmounts(User)` filter by owner, and create sets the owner.
  Also reviewed the old-practice branch mistakes (IDOR, hard-coded admin, CSRF-less GET deletes, floats).
  Still open: show/edit/delete by id don't check the owner → voter next.
- **2026-11-11** — Ch19: login/logout with `form_login` (`enable_csrf`) and `logout` in the `main`
  firewall. `SecurityController` with `AuthenticationUtils` and a `logout(): never` stub. The header uses
  `app.user`. Asked why `_username` holds an email: the field name (form_login) and the lookup column
  (provider `property: email`) are separate settings, and the `_` prefix marks framework fields.
  Gap found in review, fixed: the `app.user` header was missing from the first commit.
- **2026-11-11** — Ch18: `/register` with `RegistrationFormType` (`plainPassword` unmapped, NotBlank +
  Length min 8), hashed with `UserPasswordHasherInterface`, `Assert\Email` on email.
  Gap found in review, fixed: no `UniqueEntity`, so a duplicate email hit the DB unique index (500).
  Learned: `ORM\UniqueConstraint` = the table's last line of defence, `UniqueEntity` = the form message.
- **2026-11-11** — Ch17: `composer require security` and `make:user` (email as the identifier,
  hashed password). The migration created the `"user"` table (quoted because `user` is a reserved word)
  with a unique email. `security:hash-password` shows `$2y$13$…` hashes. Nothing is protected yet.
- **2026-11-11** — Ch16 and the delete lesson: edit and delete. Edit takes `Expense $expense` (automatic
  404), calls only `flush()`, uses nullable setters, and shares a `_form.html.twig` partial with create.
  Delete is POST-only with a CSRF token (`symfony/security-csrf`, `isCsrfTokenValid`).
  Gaps found in review, all fixed: the first delete was a GET form with no CSRF (a URL could
  delete), edit/delete with a missing id gave a 200 or a 500. **M3 complete.**
- **2026-11-11** — Ch15: server-side validation (`NotBlank`, `Length`, `Positive`, `NotNull`).
  Without it, an empty description was only stopped by Postgres NOT NULL, as a 500.
- **2026-11-11** — Ch14 and beyond: `ExpenseFormType` (`choice_label` set to `name`) and
  `/expense/create` with `handleRequest` → `isSubmitted && isValid` → `persist`/`flush` → flash →
  redirect (Post/Redirect/Get). The flash loop is in `base.html.twig`, and the first expense was saved
  through the form. Profiler added in require-dev. Still open: no CSRF token
  (`security-csrf` not installed) and no server-side validation.
- **2026-11-08** — Ch13: `Category` entity plus `Expense` ManyToOne `category` (nullable, because
  existing rows have none). The migration added `category_id` with a foreign key and an index.
  Linked rows with SQL. Twig prints `expense.category.name ?? 'No category'` on the list and the
  detail page. **M2 complete.**
- **2026-11-08** — Ch12: list and detail pages read from the DB (`findBy` newest first, `find` plus
  `createNotFoundException`). Explored on my own: `persist`/`flush`, a QueryBuilder method
  `findByAmountAtMost`, and a `SUM` total. Gaps found in review, all fixed: data was written on a GET
  (`?create`), not-found redirected instead of returning 404, `$$` and a missing `)` gave 500s.
  New habit: check every page's status before committing.
- **2026-11-08** — Ch11: first migration. `make:migration` wrote `CREATE TABLE expense`, read it,
  then ran `doctrine:migrations:migrate`. The table has `spent_at DATE` and `amount NUMERIC(10,2)`.
- **2026-11-08** — Ch10: `Expense` entity via `make:entity` (maker installed with `--dev`).
  Gap: accepted the maker's default `datetime_immutable` for `spentAt`. Fixed it to
  `DATE_IMMUTABLE` before the first migration, so it cost nothing.
- **2026-11-05** — Ch9: installed Doctrine (`symfony/orm-pack`) after setting
  `extra.symfony.docker false`, so the recipe didn't add a second Postgres. `DATABASE_URL` in
  `.env.local` points to `db:5432/expensetracker`, and `dbal:run-sql` confirms it connects.
  Tip: `.env.local` is a full copy of the old `.env`. It only needs the lines you override.
- **2026-11-05** — Ch8: menu links with `path()` in `base.html.twig` (Home + Expense 1, using
  `{'id': 1}`). Saw that changing the route URL doesn't break `path()` links, and that a missing
  `id` gives a loud 500. **M1 complete.**
- **2026-11-05** — Ch7: one layout for every page. Added a header and footer to `base.html.twig`.
  Both `expense/show` and `home/index` now extend it. Wrote the home page conversion without
  code to copy. Routes now follow `app_<topic>_<action>` (`app_home_index`, `app_expense_show`).
- **2026-11-05** — Ch6: first Twig template. `composer require twig`, then
  `ExpenseController extends AbstractController` and `render()`. Found auto-escaping, then
  used `|raw` to turn it off (fine for hard-coded text, never for user data).
  Open: route still named `expense_show`, and the template path has a leading `/`.
- **2026-11-05** — Ch5: route parameters. `ExpenseController::show(int $id)` on
  `/expense/{id}` with `requirements: ['id' => '\d+']`. `/expense/abc` now stops at the router
  ("No route found") instead of failing in the controller ("parameter is invalid").
  Note: the route is named `expense_show`, while home uses `app_home`. Pick one naming style.
- **2026-11-04** — Ch4: first route and controller (`HomeController`, `#[Route('/')]`).
  Gap: forgot `new` before `Response`. Read the red debug page ("undefined function") and
  fixed it alone. `/hello` returns 404 because no route matches it.
- **2026-11-04** — Ch3: Docker dev setup. Typed `Dockerfile.dev` (php:8.4-cli-alpine plus
  pdo_pgsql) and `compose.yaml` (app on 8000, db on 5433, because the blog already uses 5432).
  The localhost:8000 welcome page works. Commit 090a4ea.
- **2026-11-04** — Ch2: cleared `main` and created a fresh Symfony 8.1.11 skeleton through
  the `composer:2` image, because local PHP 8.3 is too old. Composer refuses a folder that
  isn't empty, so the project was created in `skeleton/` and copied up.
- **2026-11-04** — Ch1: saved the old practice code on `old-practice` (f40f40a). Moved the
  Mailtrap password out of `.env` into `.env.local`. Guessed right that the controllers
  disappear from `main`.
- **2026-11-04** — Plan agreed: restart on Symfony 8.1 with Twig first, Postgres, and the same
  together-mode workflow as the blog.
