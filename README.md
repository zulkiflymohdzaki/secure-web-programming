# Secure Web Programming with PHP and MySQL: companion code

This is the free companion code for the textbook *Secure Web Programming with PHP and MySQL* by Zulkifly Mohd Zaki. You do not need an account to download it.

> **Warning:** the folder `code/labs` contains pages that are vulnerable on purpose, so that you can study the attacks and repair them. Run them only on your own computer, at the address `127.0.0.1`. Never put them on a server that other people can reach.

## Download

Choose the green **Code** button near the top of this page, then **Download ZIP**, and unpack the file. If you use Git, you can clone the repository instead.

## What is inside

| Folder | Contents | Chapters |
|---|---|---|
| `code/ch02` to `code/ch05` | Short examples of forms, PHP, MySQL and JavaScript | 2 to 5 |
| `code/secure` | The finished room booking application | 6 to 14 |
| `code/labs` | Pages that are vulnerable on purpose | Lab tasks |

## Install

The code needs PHP 8.5 or later and MySQL 8.4 or later. It was tested on PHP 8.6.1 and MySQL 9.7.4. The simplest way is [Docker Desktop](https://www.docker.com/products/docker-desktop/), which downloads the right versions for you.

### The booking application

1. Open a terminal in the folder `code/secure`.
2. Create a file named `.env` in this folder. Write one line in it, with a password of your own:

   ```
   DB_PASS=write-your-own-here
   ```

3. Start the application. The first time, wait about half a minute while the database is prepared.

   ```
   docker compose up -d --build
   ```

4. Open <http://127.0.0.1:8080/register.php> and create an account.

### The chapter examples and the labs

1. Open a second terminal in the folder `code/labs`.
2. Give the same command as in step 3 above.
3. Open <http://127.0.0.1:8081/ch03/booking.php> for the examples, or <http://127.0.0.1:8081/labs/sqli.php> for the labs.

### Stop

Give the command `docker compose down` in the same folder. Add `-v` to delete the data as well and begin again.

Appendix A of the book explains every step, how to become an administrator, and how to use XAMPP instead of Docker. With XAMPP, never put the folder `secure` inside `htdocs`.

## Use it responsibly

Try the attacks in the book only on this code, on your own computer. Testing a system that belongs to somebody else without written permission is against the law in many countries.

## Licence

The code is under the [MIT License](LICENSE): you may use, change and share it, also in teaching, if you keep the copyright notice. It comes without any warranty. The licence covers the code only and not the text or figures of the book.
