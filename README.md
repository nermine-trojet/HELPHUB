# HelpHub – Donation Platform 💙

##  Project Overview
HelpHub is a web-based donation management system built with **PHP (MVC architecture) and MySQL**, designed for **charity associations** and **donors**.  
It allows associations to manage projects and track donations, while donors can register, explore initiatives, and contribute.  

This project demonstrates my ability to design and implement **full-stack systems** with structured workflows and data analytics, bridging both **Management Engineering** and **Data Science** domains.

---

##  Key Features
-  **User Roles:** Donors and Association Managers.
-  **Project Management:** Create, update, and track donation projects.
-  **Donation Tracking:** Log and view contributions per donor/project.
-  **Database Analytics:** Structured MySQL schema enables insights into donor behavior and fundraising performance.
-  **Authentication System:** Secure registration/login for different user types.
-  **MVC Architecture:** Clear separation of **Model (data handling), View (UI), Controller (logic)** for maintainable code.
-  **UI/UX Design:** Professional, intuitive interface with responsive design.

---

##  Tech Stack
- **Frontend:** HTML, CSS, Bootstrap, JavaScript
- **Backend:** PHP (MVC structure)
- **Database:** MySQL (`helphub` schema with `donateur`, `responsable_association`, `projet`, `donateur_project` tables)
- **Tools:** phpMyAdmin, VS Code

---

##  Database Schema (simplified)
```sql
donateur(id_donateur, nom, prenom, email, mot_de_passe, ...)

responsable_association(id_responsable, nom, email, mot_de_passe, ...)

projet(id_projet, titre, description, montant_objectif, montant_actuel, id_responsable, ...)

donateur_project(id, id_donateur, id_projet, montant_don, date_don, ...)
## 📸 Screenshots


## 📸 Screenshots

### Homepage
![Homepage](screenshots/mainpage.png)

### Dashboard
![Dashboard](screenshots/dashboard.png)

### Adding a Project or Donation
![Donation Form](screenshots/addproject.png)
