const {
    default: makeWASocket,
    useMultiFileAuthState,
    DisconnectReason,
} = require("@whiskeysockets/baileys");

const { Boom } = require("@hapi/boom");
const express = require("express");
const qrcode = require("qrcode-terminal");

const app = express();
const port = 8001;

app.use(express.json());

async function startSock() {
    const { state, saveCreds } = await useMultiFileAuthState("auth");

    const sock = makeWASocket({
        auth: state,
        browser: ["Ubuntu", "Chrome", "22.04.4"],
    });

    sock.ev.on("connection.update", (update) => {
        const { connection, lastDisconnect, qr } = update;

        if (qr) {
            console.log("📱 Scan QR berikut untuk login WhatsApp:");
            qrcode.generate(qr, { small: true });
        }

        if (connection === "close") {
            const shouldReconnect =
                (lastDisconnect.error = Boom)?.output?.statusCode !==
                DisconnectReason.loggedOut;
            console.log("Koneksi terputus. Reconnect?", shouldReconnect);
            if (shouldReconnect) startSock();
        } else if (connection === "open") {
            console.log("✅ Terhubung ke WhatsApp Gateway");
        }
    });

    sock.ev.on("creds.update", saveCreds);

    // Endpoint kirim pesan
    app.post("/send-message", async (req, res) => {
        const token = req.headers["authorization"]?.replace("Bearer ", "");
        if (token !== "123456") {
            return res.status(401).json({
                status: false,
                message: "Unauthorized",
            });
        }

        const { number, message } = req.body;
        console.table({number, message});

        if (!number || !message) {
            return res.status(400).json({
                status: false,
                message: "Number dan message wajib diisi",
            });
        }

        try {
            const formattedNumber = number.replace(/\D/g, "");
            const jid = formattedNumber + "@s.whatsapp.net";
            console.table({formattedNumber, jid})

            await sock.sendMessage(jid, { text: message });

            res.status(200).json({
                status: true,
                message: "Pesan berhasil dikirim",
            });
        } catch (error) {
            console.error("❌ Gagal kirim pesan:", error);
            res.status(500).json({
                status: false,
                message: "Gagal mengirim pesan",
            });
        }
    });
}

startSock();

app.get("/", function (req, res) {
    res.send("On")
})

app.listen(port, () => {
    console.log(`🚀 Server WhatsApp Gateway aktif di http://localhost:${port}`);
});
