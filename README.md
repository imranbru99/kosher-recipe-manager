# Kosherpot

Kosherpot stores a recipe, whether it is meat, dairy, or pareve, and the hechsher notes for a Passover version.

![List in Kosherpot](docs/screenshots/list.svg)

![Form in Kosherpot](docs/screenshots/form.svg)

![Pocket view of Kosherpot](docs/screenshots/pocket.svg)

Kosherpot is a Judaism desk for **Kosher Recipe Manager**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Recipes** and **Households**.

## Why it exists now

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Kosherpot, that week is not a banner. You open **Recipes** and write **Recipe** while the date is still true. Kosherpot stores a recipe, whether it is meat, dairy, or pareve, and the hechsher notes for a Passover version.

## Pictures

The three pictures are this product. The list shows saved recipes rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Recipe | `recipe_name` | string | written by the steward |
| Category | `category` | select | meat, dairy, pareve |
| Serves | `serves` | int | written by the steward |
| Passover version | `passover` | bool | written by the steward |
| Hechsher note | `hechsher_note` | string | written by the steward |
| Last made | `last_made` | date | written by the steward |
| Method | `method` | text | written by the steward |

**Recipe.** On the Recipes form this is the string a steward fills for Kosherpot. A saved example from the seeder looks like: Recipe 1.

**Category.** On the Recipes form this is the select a steward fills for Kosherpot. A saved example from the seeder looks like: meat.

**Serves.** On the Recipes form this is the int a steward fills for Kosherpot. A saved example from the seeder looks like: 3.

**Passover version.** On the Recipes form this is the bool a steward fills for Kosherpot. A saved example from the seeder looks like: yes.

**Hechsher note.** On the Recipes form this is the string a steward fills for Kosherpot. A saved example from the seeder looks like: Hechsher note 1.

**Last made.** On the Recipes form this is the date a steward fills for Kosherpot. A saved example from the seeder looks like: 2026-12-02.

**Method.** On the Recipes form this is the text a steward fills for Kosherpot. A saved example from the seeder looks like: Notes for method on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Recipe | Category | Serves | Passover version | Hechsher note | Last made | Method |
| --- | --- | --- | --- | --- | --- | --- |
| Recipe 1 | meat | 3 | yes | Hechsher note 1 | 2026-12-02 | Notes for method on record 1. |
| Recipe 2 | dairy | 7 | no | Hechsher note 2 | 2026-12-03 | Notes for method on record 2. |
| Recipe 3 | pareve | 11 | yes | Hechsher note 3 | 2026-12-04 | Notes for method on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Recipes can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts recipes rows and households.
3. Open **Recipes**. Edit a seeded row or create one.
4. Fill Recipe, Category, Serves, Passover version, Hechsher note, Last made, Method.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Kosherpot does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `kosher_recipes` when a household asks for its own copy.
- Remind stewards the day before a dated **Category** falls due.
- Let two people edit the same Kosherpot row without overwriting each other’s last note.
- Keep a weekly digest that lists open recipes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

