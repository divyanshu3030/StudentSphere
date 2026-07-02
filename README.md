# 🎓 Student Sphere

Student Sphere is a student learning platform that provides study materials, video lectures, discussion forums, assignments, and an AI-powered chatbot to help students learn more effectively.

---

## 🚀 Features

- 🔐 User Registration & Login System (PHP + MySQL)
- 🏠 Student Dashboard
- 📚 Course & Subject Management
- 📝 Assignment Section
- 💬 Student Discussion Forum
- 🤖 AI Chatbot (Flask + Scikit-learn)
- 🔍 Search & Subject Filtering
- 📱 Responsive Design
- 🎥 Video Lecture Integration
- 📄 Notes Download Section

---

## 🛠️ Technologies Used

### Frontend
- HTML5
- CSS3
- JavaScript

### Backend
- PHP
- Python (Flask)

### Database
- MySQL

### AI Chatbot
- Flask
- Scikit-learn
- TF-IDF Vectorizer
- Cosine Similarity

---

## 📂 Project Structure

```
StudentSphere/
│
├── ai-chatbot/
│   ├── app.py
│   ├── templates/
│   ├── knowledge111.csv
│
├── css/
├── images/
├── logo/
├── photos/
├── class html/
│
├── home.php
├── dashboard.php
├── register.php
├── logout.php
├── config.php
├── forum.html
├── forum.js
├── courses.html
├── assignment.html
├── contact.html
├── about.html
├── app.js
│
└── README.md
```

---

## ⚙️ Installation

### Clone Repository

```bash
git clone https://github.com/your-username/StudentSphere.git
```

Move inside the project

```bash
cd StudentSphere
```

---

## 🗄️ Database Setup

1. Create a MySQL database.

2. Update your database credentials in

```
config.php
```

Example

```php
$host="localhost";
$user="root";
$password="";
$dbname="studentsphere";
```

3. Import your SQL file into MySQL.

---

## 🤖 AI Chatbot Setup

Go to chatbot folder

```bash
cd ai-chatbot
```

Install dependencies

```bash
pip install flask flask-cors scikit-learn
```

Run chatbot

```bash
python app.py
```

The chatbot will start at

```
http://127.0.0.1:5000
```

---

## 💻 Running PHP Project

If using XAMPP

1. Copy project into

```
htdocs/
```

2. Start

- Apache
- MySQL

3. Open

```
http://localhost/StudentSphere/
```

---

## 📸 Screenshots



<img width="1910" height="891" alt="Screenshot 2026-07-02 084319" src="https://github.com/user-attachments/assets/0efb9b0b-d1b5-4a1e-8623-aad111f92889" />

<img width="1900" height="888" alt="Screenshot 2026-07-02 084311" src="https://github.com/user-attachments/assets/14cc5e3b-cfda-4e3b-a93b-4a5a3087709b" />

<img width="1887" height="907" alt="Screenshot 2026-07-02 084339" src="https://github.com/user-attachments/assets/f0ba6bed-cc6d-4d4c-9832-1933b29c1617" />

<img width="1847" height="903" alt="Screenshot 2026-07-02 084355" src="https://github.com/user-attachments/assets/f67e636e-1113-459b-bac0-ef46425ca933" />

<img width="1890" height="682" alt="Screenshot 2026-07-02 084542" src="https://github.com/user-attachments/assets/f740677a-0259-49c1-be15-2a9079a7ba23" />

<img width="1623" height="547" alt="Screenshot 2026-07-02 084408" src="https://github.com/user-attachments/assets/e8274f3e-a8c8-41f5-9274-cd66b3f79667" />

<img width="1595" height="795" alt="Screenshot 2026-07-02 084532" src="https://github.com/user-attachments/assets/213caa72-64c5-461c-86f4-0a1f80c87da2" />



---

## 🎯 Future Improvements

- User Profile
- Admin Panel
- Notes Upload
- PDF Viewer
- Online Quiz
- Certificates
- Dark Mode
- Email Verification
- Forgot Password
- Real-time Chat

---

## 👨‍💻 Author

**Divyanshu Negi**


---

## ⭐ Support

If you like this project, don't forget to give it a ⭐ on GitHub.
