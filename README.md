# ci4-web3prelims
Group portfolio website built with CodeIgniter 4.

Live site: https://web3prelims.ifree.page/

## Members and Modules
| Member | Module |
|---|---|
| Ma. Allyssa Louise C. Illut | Home, About and Developers pages |
| Benjie Caaya | Projects, School and Contact pages |
| Mary Joy Ragas | Navigation bar and website layout |

## How to Install and Run
1. Install PHP 8.2 or higher (XAMPP) with intl and mbstring enabled.
2. Clone: `git clone https://github.com/Glazyme/ci4-web3prelims.git`
3. Go into the project folder: `cd ci4-web3prelims`
4. Create a `.env` file in the project folder:
   ```
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   ```
5. Run `php -S localhost:8080` in the project folder.
6. Open http://localhost:8080/

## OOP Topics
| Topic | File | Line |
|---|---|---|
| Class | app/Controllers/Home.php | 5 |
| Inheritance | app/Controllers/Home.php | 5 |
| Abstract class | app/Controllers/BaseController.php | 23 |
| Encapsulation (private method) | app/Controllers/Home.php | 137 |
| Method call on the object ($this) | app/Controllers/Home.php | 11 |