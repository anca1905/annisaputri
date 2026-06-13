import makeWASocket, { DisconnectReason, useMultiFileAuthState, fetchLatestBaileysVersion } from '@whiskeysockets/baileys';
import qrcode from 'qrcode-terminal';
import express from 'express';
import pino from 'pino';
import QRCode from 'qrcode';
import fs from 'fs';
import path from 'path';

const app = express();
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

const PORT = 3000;
let sock = null;
let connectionState = 'disconnected';

async function connectToWhatsApp() {
    const { state, saveCreds } = await useMultiFileAuthState('auth_info_baileys');
    
    let version = [2, 3000, 1017531287]; // Fallback version
    try {
        const latestVersion = await fetchLatestBaileysVersion();
        if (latestVersion && latestVersion.version) {
            version = latestVersion.version;
            console.log(`Menggunakan versi WhatsApp Web terbaru: ${version.join('.')}`);
        }
    } catch (err) {
        console.error('Gagal mengambil versi terbaru, menggunakan fallback:', err.message);
    }
    
    sock = makeWASocket({
        version,
        auth: state,
        printQRInTerminal: false,
        logger: pino({ level: 'silent' })
    });

    sock.ev.on('connection.update', (update) => {
        const { connection, lastDisconnect, qr } = update;
        if (qr) {
            connectionState = 'disconnected';
            console.log('\n--- SCAN QR CODE DI BAWAH DENGAN WHATSAPP ANDA ---');
            qrcode.generate(qr, { small: true });
            console.log('--------------------------------------------------\n');

            // Save as PNG in public folder of Laravel app
            QRCode.toFile('../public/qr.png', qr, { width: 300 }, (err) => {
                if (err) console.error('Gagal menyimpan QR di public:', err);
                else console.log('QR Code disimpan di public/qr.png');
            });
            
            // Save as PNG in artifacts folder
            const artifactPath = 'C:\\Users\\User\\.gemini\\antigravity-ide\\brain\\6035cf52-e2ee-437c-9b7b-c8d79065cc87\\qr.png';
            QRCode.toFile(artifactPath, qr, { width: 300 }, (err) => {
                if (err) console.error('Gagal menyimpan QR di artifacts:', err);
                else console.log('QR Code disimpan di artifacts.');
            });
        }
        if (connection === 'close') {
            connectionState = 'disconnected';
            console.error('Koneksi ditutup karena error:', lastDisconnect?.error);
            const shouldReconnect = lastDisconnect?.error?.output?.statusCode !== DisconnectReason.loggedOut;
            console.log('Mencoba menghubungkan kembali...', shouldReconnect);
            if (shouldReconnect) {
                connectToWhatsApp();
            }
        } else if (connection === 'open') {
            connectionState = 'connected';
            console.log('WhatsApp terhubung dengan sukses!');

            // Delete QR Code when connected
            const qrPublicPath = '../public/qr.png';
            if (fs.existsSync(qrPublicPath)) {
                try {
                    fs.unlinkSync(qrPublicPath);
                    console.log('File qr.png dihapus karena sudah terhubung.');
                } catch (err) {
                    console.error('Gagal menghapus qr.png:', err);
                }
            }
            const qrArtifactPath = 'C:\\Users\\User\\.gemini\\antigravity-ide\\brain\\6035cf52-e2ee-437c-9b7b-c8d79065cc87\\qr.png';
            if (fs.existsSync(qrArtifactPath)) {
                try {
                    fs.unlinkSync(qrArtifactPath);
                } catch (err) {}
            }
        }
    });

    sock.ev.on('creds.update', saveCreds);
}

// Helper: delay between messages to avoid rate limiting
const delay = (ms) => new Promise(resolve => setTimeout(resolve, ms));

// API Endpoint to send message
app.post('/send', async (req, res) => {
    const { target, message } = req.body;
    
    if (connectionState !== 'connected' || !sock) {
        return res.status(500).json({ status: false, message: 'WhatsApp client is not connected' });
    }

    try {
        // Format target number (must end with @s.whatsapp.net)
        let formattedTarget = target.replace(/[^0-9]/g, '');
        if (formattedTarget.startsWith('0')) {
            formattedTarget = '62' + formattedTarget.substring(1);
        }
        formattedTarget = formattedTarget + '@s.whatsapp.net';

        console.log(`Mengirim pesan ke ${formattedTarget}...`);
        
        // Retry logic: up to 3 attempts with delays
        let lastError = null;
        for (let attempt = 1; attempt <= 3; attempt++) {
            try {
                await delay(1500); // 1.5s delay before each attempt
                await sock.sendMessage(formattedTarget, { text: message });
                console.log(`✅ Pesan terkirim ke ${target} (${formattedTarget}) [percobaan ${attempt}]`);
                return res.json({ status: true, message: 'Message sent successfully' });
            } catch (sendErr) {
                lastError = sendErr;
                console.error(`⚠️ Percobaan ${attempt}/3 gagal untuk ${target}: ${sendErr.message}`);
                if (attempt < 3) {
                    await delay(2000); // wait 2s before retry
                }
            }
        }
        
        console.error(`❌ Gagal mengirim pesan ke ${target} setelah 3 percobaan:`, lastError.message);
        return res.status(500).json({ status: false, message: lastError.message });
    } catch (error) {
        console.error(`❌ Gagal mengirim pesan ke ${target}:`, error.message);
        return res.status(500).json({ status: false, message: error.message });
    }
});

// Health check endpoint
app.get('/status', (req, res) => {
    res.json({ 
        status: connectionState,
        timestamp: new Date().toISOString()
    });
});

// Logout and disconnect endpoint
app.post('/logout', async (req, res) => {
    try {
        console.log('Menerima permintaan logout/putuskan koneksi...');
        
        // 1. Delete public/qr.png if it exists
        const qrPublicPath = '../public/qr.png';
        if (fs.existsSync(qrPublicPath)) {
            try {
                fs.unlinkSync(qrPublicPath);
            } catch (err) {
                console.error('Gagal menghapus public qr.png:', err);
            }
        }

        // 2. Delete artifact qr.png if it exists
        const qrArtifactPath = 'C:\\Users\\User\\.gemini\\antigravity-ide\\brain\\6035cf52-e2ee-437c-9b7b-c8d79065cc87\\qr.png';
        if (fs.existsSync(qrArtifactPath)) {
            try {
                fs.unlinkSync(qrArtifactPath);
            } catch (err) {}
        }

        // 3. Clear auth_info_baileys folder
        const authPath = './auth_info_baileys';
        if (fs.existsSync(authPath)) {
            try {
                fs.rmSync(authPath, { recursive: true, force: true });
                console.log('Folder auth_info_baileys berhasil dihapus.');
            } catch (err) {
                console.error('Gagal menghapus folder auth_info_baileys:', err);
            }
        }

        connectionState = 'disconnected';

        // 4. Log out or end the current socket connection
        if (sock) {
            try {
                await sock.logout();
            } catch (err) {
                console.log('Socket logout error:', err.message);
                try {
                    sock.end();
                } catch (e) {}
            }
            sock = null;
        }

        // 5. Restart connection to generate a new QR Code
        setTimeout(() => {
            connectToWhatsApp();
        }, 1000);

        return res.json({ status: true, message: 'WhatsApp session logged out and restarted successfully' });
    } catch (error) {
        console.error('Error during logout:', error);
        return res.status(500).json({ status: false, message: error.message });
    }
});

app.listen(PORT, () => {
    console.log(`Local WhatsApp Gateway API berjalan di http://localhost:${PORT}`);
    connectToWhatsApp();
});
