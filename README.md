# quizwiz-back-sandro-adamashvili

## 📑 Table of Contents

-   [Introduction](#introduction)
-   [Prerequisites](#prerequisites)
-   [Tech Stack](#tech-stack)
-   [Getting Started](#getting-started)
-   [Development](#development)
-   [Resources](#resources)

---

## Introduction

**QuizWiz** is a quiz platform that allows users to:

-   Browse available quizzes
-   Filter quizzes by different criteria
-   Register and log in securely
-   Fill out quizzes and see results

The project provides a public-facing API for the front-end and a dedicated admin panel to manage quizzes, users, categories, levels, questions, and answers.  
It is built with modern Laravel architecture, offering secure API handling, an admin panel, and structured development processes.

---

## Prerequisites

Before working with this project, ensure the following tools are installed:

-   PHP **8.2** or higher
-   Composer
-   Node.js **v18** or higher
-   NPM
-   MySQL or SQLite
-   Required PHP extensions for Laravel
-   Git

---

## Tech Stack

-   **Framework:** Laravel 11
-   **API Protection:** Laravel Sanctum
-   **Admin Panel:** Filament
-   **Database:** MySQL (default) / SQLite (for local development)
-   **Linter & Formatter:** Laravel Pint
-   **API Testing:** PHPUnit

---

## Getting Started

### Server Setup

Clone the repository and set up the project:

```bash
git clone https://github.com/my-app.git
cd my-app
```

Install dependencies:

```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan storage:link
touch database/database.sqlite
```

### Configure Environment

Update your .env file for local development:

```ini
APP_URL=https://app-url.ge
FRONTEND_URL=https://front-app-url.ge
SANCTUM_STATEFUL_DOMAINS=front-app-url.ge

SESSION_DOMAIN=app-domain.ge

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Also, configure mail variables in .env for sending emails properly.

### Finalize Setup

```
php artisan optimize
php artisan migrate
```

---

## Development

### Useful Commands

Start the Laravel development locally:

```bash
php artisan serve
```

Run tests with:

```bash
php artisan test
```

Apply code formatting with:

```
./vendor/bin/pint
```

or

```
composer pint
```

### Database Design

<img src="public/assets/quizwiz-database.png" alt="quizwiz database design" />

---

## Resources

-   [Database Design Diagram](https://drawsql.app/teams/sandro-6/diagrams/quizwiz)

-   [Back Project Repository](https://github.com/RedberryInternship/quizwiz-back-sandro-adamashvili)

-   [Front Project Repository](https://github.com/RedberryInternship/quizwiz-front-sandro-adamashvili)

-   [Assignement Docs](https://redberry.gitbook.io/assignment-ii-quiz-wiz)

-   [Figma Design](https://www.figma.com/design/QTWoxa2OYVayZ04WJ0ZZ9k/QuizWiz?node-id=1238-2202&p=f&t=iOVn2TmfViwAr4vJ-0)

-   [Deployed Website (back)](https://back-quizwiz.sandro-adamashvili.redberryinternship.ge)

-   [Deployed Website (front)](https://front-quizwiz.sandro-adamashvili.redberryinternship.ge)
