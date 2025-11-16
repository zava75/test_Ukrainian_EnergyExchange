# 🚀 Project Setup Guide (Dockerized Laravel)

This guide provides quick steps to set up and run your Laravel application using Docker Compose.

## 1 Clone the Repository

First, clone the project from your Git repository:

```bash
git clone [YOUR_REPOSITORY_URL]
cd [YOUR_PROJECT_DIRECTORY]
````

---

## 2 Start the Environment

Use Docker Compose to build and run all services (Nginx, PHP-FPM, MySQL, phpMyAdmin) in the background:

<h5>Start Docker</h5>

Run the following command from your project root:

```bash
docker compose up --build
````

This will build and start all containers in detached mode.

<hr>

<h5>Running Laravel Application with Docker (PHP-FPM)</h5>

<ul>
  <li><strong>Enter the PHP-FPM container:</strong></li>
</ul>
<pre><code>docker exec -it php-fpm bash
</code></pre>

<ul>
  <li><strong>Install dependencies:</strong></li>
</ul>
<pre><code>composer install
</code></pre>

<ul>
  <li><strong>Then run:</strong></li>
</ul>
<pre>
<code>
php artisan project:start
</code>
</pre>

<ul>
  <li><strong>To fully refresh (reset migrations, seed database, clear caches):</strong></li>
</ul>

<pre>
<code>php artisan project:start --refresh
</code>
</pre>

## 3 Accessing Services

### 🌐 Laravel Application

The application is accessible via your host machine's port 80:

```
http://localhost
```

### 🗃️ phpMyAdmin Database Tool

#### 🔌 Open phpMyAdmin:

```
http://localhost:9090
```

#### 🔑 Login Credentials:

- **Username:** `root`
- **Password:** `root`

---

```

```

### API Endpoints

The following REST API endpoints are implemented in the project:


| Method   | Endpoint                         | Description                                                                                  |
| :------- | :------------------------------- | :------------------------------------------------------------------------------------------- |
| **POST** | `/api/company`                   | Creates a new company or updates an existing one, logging a new version if data has changed. |
| **GET**  | `/api/company/{edrpou}/versions` | Returns all historical versions for the specified company.                                   |



