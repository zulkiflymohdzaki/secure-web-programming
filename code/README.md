# Companion code: Secure Web Programming with PHP and MySQL

- `ch02` to `ch05`: the short examples in Chapters 2 to 5
- `secure`: the finished room booking application (Chapters 6 to 14)
- `labs`: pages that are vulnerable on purpose. Run them only on 127.0.0.1

Target: PHP 8.6 and MySQL 9.7 LTS (PHP 8.5 is the minimum).
Tested on PHP 8.6.1 and MySQL 9.7.4 in the containers supplied here.

    cd secure
    echo "DB_PASS=write-your-own-here" > .env
    docker compose up -d --build      # http://127.0.0.1:8080/register.php

    cd ../labs
    docker compose up -d --build      # http://127.0.0.1:8081/ch03/booking.php

Appendix A of the book explains every step, and also the route with XAMPP.
With XAMPP, never put the folder `secure` inside `htdocs`. See Appendix A first.
