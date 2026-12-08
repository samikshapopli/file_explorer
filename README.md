File Explorer – Web-Based File Management System

A web-based File Explorer application inspired by the Windows File Explorer interface, developed using Core PHP, JavaScript, HTML5 and CSS3.

The application provides a graphical interface to browse and manage files and folders stored on the server. It supports basic file and directory operations through PHP filesystem functions and asynchronous communication using JavaScript Fetch API.


 1. Project Overview

The File Explorer project is designed to provide a Windows-like file management experience through a web browser.

Users can navigate through directories, create new folders and files, upload files, rename existing items and delete files or empty directories.

The application uses the server's local filesystem for storing and managing files, without requiring a MySQL database.

 2. Key Features

 File and Folder Management
- Create new folders.
- Create new empty files.
- Rename existing files and folders.
- Delete files.
- Delete empty folders.
- Browse files and directories.

 File Upload
- Upload files from the local computer.
- Store uploaded files inside the selected directory.
- Dynamically refresh the current directory after uploading.

 Navigation
- Windows-inspired This PC interface.
- Quick Access sidebar.
- Desktop, Documents, Downloads, Music, Pictures and Videos navigation.
- Nested folder navigation.
- Back and forward navigation.
- Dynamic address bar displaying the current path.

  Search Functionality
- Search files and folders by name.
- Filter items in the currently opened directory.
- Dynamically display search results without a full page reload.

  User Interface
- Windows File Explorer-inspired layout.
- Toolbar with file management actions.
- Font Awesome icons.
- Interactive sidebar navigation.
- Minimize and maximize interface simulation.

 3. Technologies Used

| Category | Technologies |
|---|---|
| Frontend | HTML5, CSS3 |
| Programming | JavaScript (Vanilla JavaScript) |
| Backend | Core PHP |
| File Management | PHP Filesystem Functions |
| Asynchronous Communication | Fetch API, AJAX |
| Icons | Font Awesome 6 |
| Local Server | XAMPP, Apache |

  4. Project Architecture

The application follows a simple frontend-backend structure.

Frontend:
- HTML provides the application structure.
- CSS handles layout and styling.
- JavaScript manages user interactions and navigation.

Backend:
- PHP handles file and directory operations.
- PHP filesystem functions interact with the server's storage directory.
- Fetch API sends asynchronous requests to PHP scripts.
- PHP returns dynamically generated HTML content.

Storage:

Files and folders are stored inside the project's `storage` directory.

 5. Project Structure
file_explorer-main/
│
├── assets/
│   ├── script.js
│   └── style.css
│
├── documentation/
│   └── file.txt
│
├── storage/
│   ├── desktop/
│   ├── documents/
│   ├── downloads/
│   ├── music/
│   ├── object/
│   ├── pictures/
│   ├── videos/
│   └── [user-created files and folders]
│
├── index.php
├── content.php
├── fetch.php
├── create_file.php
├── create_folder.php
├── upload.php
├── rename.php
└── delete.php


 6. Installation and Setup

Follow these steps to run the project locally.

 Prerequisites

- PHP
- XAMPP
- Apache Web Server
- Web Browser

 Step 1: Clone the Repository

    git clone https://github.com/samikshapopli/file_explorer.git

    Alternatively, download the project as a ZIP file from GitHub.

 
Step 2: Move Project to XAMPP

Extract the project inside the `htdocs` directory.
C:\xampp\htdocs\file_explorer


Step 3: Start Apache

1. Open XAMPP Control Panel.
2. Start Apache.
3. Ensure the project directory is accessible.


Step 4: Open the Application

Open your browser and visit:

http://localhost/file_explorer/

The File Explorer dashboard will load in your browser.


Step 5: Storage Permissions

Ensure the `storage` directory is writable by the PHP/Apache process so that file and folder operations can work.


7. Database Requirements

This project does not require a MySQL database.

It uses PHP filesystem functions such as:

- `scandir()`
- `is_dir()`
- `mkdir()`
- `file_put_contents()`
- `move_uploaded_file()`
- `rename()`
- `unlink()`
- `rmdir()`

These functions are used to interact with directories and files stored on the server.


8. Screenshots

Add actual screenshots of your running application in the `screenshots` directory.


### Main Dashboard

![File Explorer Dashboard](screenshots/dashboard.png)

### Folder Navigation

![Folder Navigation](screenshots/folder-navigation.png)

### File and Folder Management

![File Management](screenshots/file-management.png)

### File Upload

![File Upload](screenshots/file-upload.png)

### Search Functionality

![Search Functionality](screenshots/search-functionality.png)


 9. Current Limitations

- Search currently filters items in the opened directory rather than recursively searching all subdirectories.
- Only empty directories can be deleted.
- File preview functionality is not currently implemented.
- Minimize and maximize controls simulate window behavior within the application interface.
- Authentication and user-level access control are not implemented.

 10. Future Enhancements

The following improvements can be added in future versions:

- Secure directory path validation.
- File type and file size validation.
- File preview for supported formats.
- Recursive search functionality.
- Multi-file upload.
- Drag-and-drop file uploading.
- Download functionality.
- Copy, cut and paste operations.
- File sorting and filtering.
- Authentication and access control.
- Improved error handling and user notifications.
- Responsive UI improvements.


 11. Learning Outcomes

Through this project, I gained practical experience in:

- PHP filesystem operations.
- File and directory management.
- Core PHP backend development.
- JavaScript Fetch API and asynchronous requests.
- Frontend and backend communication.
- Dynamic HTML rendering.
- Managing server-side files and directories.
- Building an interactive web-based application.


 12. Author

**Samiksha Popli**

Full Stack Web Developer

**GitHub:** https://github.com/samikshapopli

---

*This project was developed as a practical implementation of web-based file and directory management using Core PHP and JavaScript.*
