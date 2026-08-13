# JobBoard ZA

## Description

JobBoard ZA is a full-stack web application designed for employers to post job opportunities and for users to view, update, and delete listings. Built with a Node.js/Express REST API, a MySQL database, and a reactive Vue 3 frontend, it provides real-time full CRUD functionality.

---

## Tech Stack

- **Frontend**: Vue 3, Vite, Axios, CSS3
- **Backend**: Node.js, Express.js
- **Database**: MySQL (using `mysql2`)
- **Environment Configuration**: `dotenv`, `cors`

---

## Prerequisites

Before running the project locally, ensure you have:

- **Node.js** (v18+) and **npm** installed.
- **MySQL Server** installed and running on port `3307` (or configured via `.env`).

---

## Environment Setup

Create a `.env` file inside the `backend/` directory with your local configuration:

```env
DB_HOST=localhost
DB_PORT=3307
DB_USER=root
DB_PASSWORD=your_mysql_password
DB_NAME=jobboard_za
PORT=5000
```
