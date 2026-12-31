# SunuThérapie

**Online psychological consultation for students in Senegal.** 🥇 1st prize, AMREF Health Hackathon.

Students book a session with a psychologist, talk by video call inside the app, and get follow-up resources, all from their phone or browser.

[🌐 Website](https://sunutherapi.com) · [💻 Web app](https://app.sunutherapi.com) · [📱 Google Play](https://play.google.com/store/apps/details?id=com.khadre.sunutherapiev2)

---

## Features

- **Appointments**: psychologists publish their availability; students request and book sessions.
- **Video consultations** in the app (Agora real-time video), on mobile and web.
- **Session notes and follow-up**: private notes, evaluations, case-file transfer between psychologists.
- **Resource library**: PDF guides readable in the app.
- **Community forum** with posts and comments.
- **Push notifications** for reminders and new messages.
- **Account deletion** from the app (Google Play / App Store policy).

## Architecture

```
sunutherapie/        Mobile app (Android & iOS) — React Native, Expo
sunutherapie-web/    Web app — React, Vite, React Router
sunutherapie-api/    REST API and admin — Laravel (PHP), MySQL
deploy-web.sh        Deployment script for the web app
```

| Part | Stack |
|---|---|
| Mobile | React Native 0.85, Expo SDK 56, react-native-agora, expo-notifications, react-native-pdf |
| Web | React, Vite, agora-rtc-sdk-ng |
| Back-end | Laravel, MySQL, Linux VPS (Nginx, HTTPS) |

## Run locally

```bash
# API
cd sunutherapie-api
cp .env.example .env && composer install && php artisan key:generate
php artisan migrate && php artisan serve

# Web
cd sunutherapie-web && npm install && npm run dev

# Mobile
cd sunutherapie && npm install && npx expo start
```

## Story

SunuThérapie started at the **AMREF Health Hackathon**, where I represented Université Cheikh Anta Diop (UCAD) and won first prize. The goal: make mental-health support easy to reach for students, with privacy and without waiting lists.

## Author

**Abdourahmane Kane** — full-stack developer, Dakar · [GitHub](https://github.com/khadreHackeur00)
