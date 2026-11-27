# CyberX Toolkit

A small, independently written PHP project with two features:

- **Festival Greeting** — create a personalized greeting for a recipient and occasion.
- **YouTube Viewer** — embed a YouTube video using its 11-character ID or URL.

## Privacy and safety

This project is designed to run locally. It does **not** collect visitor IP addresses, GPS/location, webcam images, browser fingerprints, or other visitor data. It does not create a public tunnel or send links to third parties.

## Requirements

- Kali Linux, Debian, Ubuntu, or another system with PHP CLI
- A web browser
- Internet access only for YouTube playback

## Install PHP on Kali

```bash
sudo apt update
sudo apt install php
```

## Run

```bash
chmod +x cyberx.sh
./cyberx.sh
```

Open `http://127.0.0.1:8080` if the browser does not open automatically.

To use another port:

```bash
./cyberx.sh 8081
```

Press `Ctrl+C` in the terminal to stop the local server.

## Project files

- `cyberx.sh` — starts the local PHP development server.
- `index.php` — greeting generator and YouTube viewer.

## License

No license is included. Add a license only after deciding how you want others to use your original work.
