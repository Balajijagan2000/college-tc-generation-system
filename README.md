# College Transfer Certificate (TC) Generation System

A modern, customizable web application built with PHP and MySQL running on Docker to manage student records and generate professionally formatted, printable PDF Transfer Certificates (TC) formatted specifically for standard **Legal size sheets** (without layout stretching or distortion).

## Features

- **Customizable Dynamic Headers & Logo**: Upload your college logo and update settings (College Name, Type, Governing Trust, Address, Phone) instantly via the admin settings panel.
- **Secure Authentication**: Built-in authentication utilizing secure session tracking and BCrypt password encryption.
- **Role-Based Access Control (RBAC)**:
  - **Administrator (`admin`)**: Full access to imports, data entries, record edits, user management, and header settings.
  - **Standard User (`user`)**: Read-only access to search and export Transfer Certificates to PDF.
- **Batch Import**: Batch upload student records using CSV or Excel files.
- **Primary Key Constraint**: Automatic check to prevent duplicate student roll numbers.

---

## Technology Stack & Dependencies

* **Runtime Environment**: PHP `7.4-apache` (Dockerized)
* **Database**: MySQL `8.0` (Dockerized)
* **Required PHP Extensions**:
  * `mysqli` (Native MySQL database connection)
  * `pdo` & `pdo_mysql` (PDO database connectivity)
  * `zip` / `libzip-dev` (Required for Excel file decompression and parsing)
* **Backend Packages**:
  * **PHPExcel (v1.8.1)**: Used for reading and parsing student data from imported Excel (`.xls`, `.xlsx`) and `.csv` files.
* **Frontend Packages**:
  * **jsPDF (v1.5.3)**: Handles high-resolution client-side PDF document generation.
  * **html2canvas (v1.3.3)**: Converts the certificate's structured HTML template to canvas drawings for clean PDF rendering.

---

## Getting Started

### Prerequisites

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed on your machine.

### Installation & Running

1. **Clone the repository** to your local environment.
2. **Build and start the containers** using Docker Compose:
   ```bash
   docker-compose up --build
   ```
3. **Open the system** in your web browser:
   - URL: `http://localhost:8080`
4. **Log in** with the default administrator credentials:
   - **Username**: `admin`
   - **Password**: `admin`

---

## Troubleshooting

### Folder Write Permissions (Uploads & Logo)
If you encounter write/upload permission errors when importing student files or updating the college logo in settings, grant read/write access to the container uploads directory:
```bash
docker exec -it tc_gen_php chmod -R 777 /var/www/html/uploads
```

### Resetting/Initializing the Database
If you need to completely wipe the existing database volume and re-execute the initialization script (`SQL/SCHEMA.sql`), run:
```bash
docker-compose down -v
docker-compose up --build
```
This drops the existing named volume and initializes a fresh database with the default settings and administrative account.

---

## Import Excel / CSV Schema Format

When importing student files via the **Import Excel Sheet** panel, ensure your file contains the following **16 columns** in order (excluding the first row, which is treated as a header):

| Column # | Field Name | Description | Example |
| :--- | :--- | :--- | :--- |
| **1** | Roll Number | Student roll number (Unique primary key) | `18cse001` |
| **2** | Student Name | Full name of the student | `Mohan K` |
| **3** | Parent Name | Parent or Guardian's name | `Kamesh S` |
| **4** | Nationality | Nationality of the student | `Indian` |
| **5** | Religion | Religion of the student | `Hindu` |
| **6** | Community | Community of the student | `BC` / `MBC` / `OC` / `SC` |
| **7** | Date of Birth | DOB formatted as DD-MM-YYYY | `10-11-2000` or `10/11/2000` |
| **8** | Date of Join | Admission date formatted as DD-MM-YYYY | `07-08-2018` |
| **9** | Class & Course | Class/course of study | `BE CSE` |
| **10**| Semester Studied | Semester studied at leaving time | `8` |
| **11**| Qualified | Qualified to proceed to next semester | `Yes` / `Refer Marksheet` |
| **12**| Paid Dues | Whether all college dues are paid | `Yes` / `No` |
| **13**| Course Complete | Whether the course was completed | `Yes` / `No` |
| **14**| Date Left | Date the student left the college | `25-05-2022` |
| **15**| Leave Reason | Reason for leaving | `Course Complete` / `Discontinued` |
| **16**| Conduct | Conduct and character rating | `Good` |
