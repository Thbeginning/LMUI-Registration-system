# 📑 Project Master Documentation: LMUI Smart Gateway

## 1. The Core Vision
* **The Problem:** The current LMUI system is not mobile-friendly, lacks real-time progress tracking, and still relies on physical paper forms for many details.
* **The Solution:** A **Mobile-First Smart Gateway** that digitizes the entire paper form, validates file quality automatically, and provides a "Live Progress Bar" for students.

## 2. Visual Identity (The LMUI Brand)
We have officially blended the university's colors into the digital design:
* **Primary:** Deep Blue (`#003366`) — Headers and Buttons.
* **Accent:** Landmark Gold (`#FFCC00`) — Status alerts and highlights.
* **Success:** Cameroon Green (`#007A5E`) — The 100% Verified bar.
* **UI Framework:** **Bootstrap 5** (to ensure it works on every student's smartphone).

## 3. Data Architecture (The Paper-to-Digital Bridge)
Based on the physical LMUI application forms, our system captures:
* **Bio-Data:** Name, DOB, Sex, **Religion**, Address.
* **Origin:** Region of Origin and Division of Origin.
* **Family:** Guardian Name, Phone, and Nationality.
* **Academic:** School/Faculty, Department, and Program Type (HND, Degree, etc.).
* **Marketing:** Referral source (Social Media, Radio, etc.).
* **Finance:** Integrated **UNICS PLC** Bank Account tracking (`37130505963031`).

## 4. Technical Stack (The Tools)
* **Frontend:** HTML5, CSS3, JavaScript (ES6).
* **Styling:** Bootstrap 5.
* **Backend:** PHP 8.x.
* **Database:** MySQL (MariaDB) via XAMPP.
* **Server Environment:** Apache.
* **Logic:** **Smart Validator** (rejects blurry images/wrong file types instantly).

## 5. Logic Workflow (The "Killer" Features)
1. **Entry:** Access via QR Code.
2. **Step-by-Step Filling:** Data is saved to the database at every step (PHP Sessions) so progress isn't lost.
3. **Submission:** Student uploads Proof of Payment (MoMo/UNICS) and Birth Certificate.
4. **Automatic Quality Check:** The system checks if the file is too small and asks for a clearer one.
5. **Admin Review:** The Registrar sees a dashboard of "Pending" students, reviews the digital files, and clicks "Approve."
6. **Progress Tracking:** Students enter their phone number to see their status:
    * **20%:** Bio-data finished.
    * **60%:** Documents uploaded (Under Review).
    * **100%:** Verified & Registered.

## 6. Files Created
| File Name | Purpose | Status |
| --- | --- | --- |
| `project_overview.md` | Master documentation. | ✅ Complete |
| `workflow.md` | Workflow steps. | ✅ Complete |
| `database.sql` | MySQL Tables Schema. | ✅ Complete |
| `db.php` | Database Connection. | ✅ Complete |
