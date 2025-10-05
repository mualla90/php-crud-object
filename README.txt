PHP Pure CRUD System (Object-Oriented)

Description:
------------
This project demonstrates a basic CRUD (Create, Read, Update, Delete) system using pure PHP and object-oriented programming. Data is stored in an array within a class, without using any external database.

Features:
---------
- Create: Add a new item to the array
- Read: Display an item by its index
- Update: Modify an item at a specific index
- Delete: Remove an item from the array and reindex it

How to Run:
-----------
1. Make sure you have PHP installed (e.g., via XAMPP, WAMP, or CLI).
2. Save the code in a file named `index.php`.
3. Place the file in your local server directory (e.g., `htdocs` for XAMPP).
4. Open your browser and navigate to: http://localhost/index.php
5. The output will display the results of the CRUD operations.

File Structure:
---------------
- index.php       → Main PHP file containing the CRUD class and method calls
- README.txt      → This explanation file

Notes:
------
- All operations are performed on an internal array stored in the object.
- Changes to the array persist within the object across method calls.
- You can modify the method calls at the bottom of `index.php` to test different scenarios.

