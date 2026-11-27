# CyberX — Visitor Analytics Lab

An educational PHP web app demonstrating **transparent, opt-in** collection of basic visit information.

## Features
- Festival greeting and YouTube viewer from the starter app (see `index.php` if you merge that interface).
- The main page includes festival greetings and a YouTube viewer. `visitors.php` displays a privacy notice and requires acknowledgement before recording.
- Records connecting IP address, browser user-agent, and UTC timestamp.
- Password-protected admin dashboard.
- No camera, microphone, GPS, contacts, or file access.

## Requirements
- Kali Linux / Debian / Ubuntu
- PHP CLI

## Install and run locally
```bash
sudo apt update
sudo apt install php
chmod +x cyberx.sh
export CYBERX_ADMIN_PASSWORD='replace-this-with-a-long-unique-password'
./cyberx.sh
```
Open `http://127.0.0.1:8080` for the greeting/YouTube tools, `http://127.0.0.1:8080/visitors.php` for opt-in analytics, and `http://127.0.0.1:8080/dashboard.php` for the admin dashboard.

## Cloudflare Tunnel (temporary test URL)
1. Install `cloudflared` using Cloudflare's official instructions: https://developers.cloudflare.com/cloudflare-one/connections/connect-networks/downloads/
2. Start CyberX in one terminal.
3. In a second terminal run:
```bash
cloudflared tunnel --url http://localhost:8080
```
4. Cloudflare prints a temporary `trycloudflare.com` URL. Share it only with people who understand the notice. Stop the tunnel with Ctrl+C.

A temporary tunnel makes your local service reachable from the internet. Use a strong dashboard password, keep PHP and Kali updated, and stop the tunnel when finished. Do not use this as a production hosting setup.

## Important notes
- IP addresses are personal data in many jurisdictions. Provide notice, collect only what you need, secure the logs, and delete them when no longer needed.
- The app trusts `CF-Connecting-IP` when present because it is intended for use behind Cloudflare Tunnel. Do not add arbitrary `X-Forwarded-For` trust.
- `logs/visitors.json` is runtime data and must not be committed or published.
- This project does not determine precise GPS location. IP geolocation is approximate and is intentionally not included.

## License
No license is included. Choose a license for your original work if and when you are ready.
