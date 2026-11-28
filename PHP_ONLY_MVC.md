# ESFAST PHP-ONLY MVC

This build removes legacy HTML/JavaScript source files from the application and keeps the web UI as PHP Views.

## Flow
Request -> index.php -> App Router -> Controller -> Model -> PDO -> PHP View

## Allowed
- PHP classes
- PHP Views containing HTML markup rendered by PHP
- CSS/images/fonts as static presentation assets
- PDO prepared statements

## Forbidden in application source
- .html pages
- .js files
- mysqli_*
- SQL in Views
- direct database connection in Views/Controllers
- localStorage/sessionStorage for business state

## Business state
- Authentication: PHP Session
- Cart: PHP Session
- Orders: MySQL/PDO
- Voucher: MySQL/PDO
- Admin authorization: PHP server-side
