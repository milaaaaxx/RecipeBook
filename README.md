# RecipeBook

RecipeBook is a web app for collecting and organizing recipes. You can enter a recipe, save it to a MySQL database, and find it again in your saved recipes list.

## Features

- Add a recipe with its name, description, ingredients, and instructions.
- Include preparation time, servings, and a category.
- Save recipes in a MySQL database.
- View saved recipes as cards on the page.
- Delete a recipe individually.
- Expand longer text when you want to read the full description or instructions.
- Use page styling and GSAP animations for a more polished experience.

## Built With

- PHP for handling forms and communicating with the database
- MySQL for storing recipes
- HTML and CSS for the page structure and design
- JavaScript and GSAP for page interactions and animations

## Project Structure

```text
RecipeBook/
├── config/
│   └── database.php
├── public/
│   ├── index.php
│   ├── style.css
│   └── animation.js
└── README.md
```

The `config/database.php` file contains the database connection settings. Keep its credentials private and do not publish real passwords in the repository.

## Run Locally

1. Clone the repository:

   ```bash
   git clone https://github.com/milaaaaxx/RecipeBook.git
   cd RecipeBook
   ```

2. Create a MySQL database and a table named `recipes` with columns matching the recipe fields used by the app: `id`, `name`, `description`, `ingredients`, `instructions`, `prep_time_minutes`, `servings`, and `category`.

3. Add your own database host, database name, username, and password to `config/database.php`. Do not commit private database credentials.

4. Start PHP's built-in development server from the project folder:

   ```bash
   php -S 127.0.0.1:8000 -t public
   ```

5. Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser.

## Project Status

The project is complete for this project week. The main features are working: recipes can be added, saved in MySQL, displayed, and deleted one at a time. The page has been styled and enhanced with animations, and the project has been uploaded to its online demo. I may return to add more features in the future.
