export const timerTargets = [
    { name: 'Teori', minutes: 60 },
    { name: 'Lab', minutes: 150 },
    { name: 'Dokumentasi', minutes: 70 },
];

export const weeklyGoals = [
    {
        title: 'Fondasi SOC, log, dan setup Wazuh',
        outcome: '20+ lab, cheat sheet Event ID dan ATT&CK, Wazuh berjalan dengan 2 endpoint, repo GitHub dibuat',
    },
    {
        title: 'SIEM dan detection engineering',
        outcome: '3 serangan terdeteksi, 8 rule terpetakan ke ATT&CK, sebagian BOTS selesai, 35+ lab kumulatif',
    },
    {
        title: 'Investigasi network, phishing, cloud, otomasi',
        outcome: '5 incident report, 1 skenario deteksi AWS, script Python IOC, 50+ lab kumulatif',
    },
    {
        title: 'Project pembeda, portofolio, wawancara',
        outcome: 'Portofolio publik, 1 artikel blog, CV dan LinkedIn baru, 30 pertanyaan wawancara, lamaran pertama',
    },
];

export const dailyRoadmap = [
    {
        title: 'Konsep SOC',
        theory: 'Peran Tier 1/2/3, alur alert → triage → eskalasi, Cyber Kill Chain',
        lab: 'TryHackMe Cyber Security 101 (intro), Pyramid of Pain, Cyber Kill Chain',
        output: 'Ringkasan alur kerja SOC dengan kata sendiri',
    },
    {
        title: 'MITRE ATT&CK dan IR',
        theory: '14 taktik ATT&CK, lifecycle NIST SP 800-61',
        lab: 'Room MITRE di TryHackMe, latihan ATT&CK Navigator',
        output: 'Daftar 10 teknik populer dan contoh deteksinya',
    },
    {
        title: 'Windows Event Log',
        theory: 'Event ID 4624, 4625, 4688, 4720, 7045',
        lab: 'TryHackMe Windows Event Logs dan Sysmon',
        output: 'Draf cheat sheet Event ID',
    },
    {
        title: 'Linux dan Web Log',
        theory: 'auth.log, syslog, web server log, DNS log',
        lab: 'TryHackMe Linux Logs, baca access.log nginx/apache',
        output: 'Cheat sheet 1-2 halaman selesai',
    },
    {
        title: 'Setup Wazuh 1',
        theory: 'Arsitektur Wazuh: manager, agent, indexer, dashboard',
        lab: 'Install Wazuh di VM lokal atau instance AWS kecil',
        output: 'Wazuh manager berjalan',
    },
    {
        title: 'Setup Wazuh 2',
        theory: 'Agent dan decoder dasar',
        lab: 'Pasang agent Linux dan Windows, cek log di dashboard',
        output: 'Repo GitHub dan README diagram lab',
    },
    {
        title: 'Review dan istirahat',
        theory: 'Ulas catatan minggu 1',
        lab: 'Ulang 1 lab yang masih lemah (opsional, 30-60 menit)',
        output: 'Ringkasan minggu 1',
    },
    {
        title: 'Wazuh rule',
        theory: 'Alur decoder → rule, alert level',
        lab: 'Buat 3 custom rule pertama',
        output: '3 rule dan screenshot',
    },
    {
        title: 'Dashboard dan alert',
        theory: 'Filter, visualisasi, notifikasi alert',
        lab: 'Buat dashboard dan alert sederhana',
        output: 'Dashboard 1 halaman',
    },
    {
        title: 'Simulasi brute force',
        theory: 'SSH/RDP brute force, Event 4625',
        lab: 'Hydra ke VM lab, deteksi di Wazuh',
        output: 'Writeup serangan 1',
    },
    {
        title: 'Port scan dan PowerShell',
        theory: 'Nmap scan, PowerShell mencurigakan, user baru (4720)',
        lab: 'Simulasikan 2 serangan, catat yang lolos deteksi',
        output: 'Writeup serangan 2 dan 3',
    },
    {
        title: 'Splunk dan SPL',
        theory: 'Splunk Fundamentals 1, SPL dasar',
        lab: 'Splunk Free dan dataset BOTS v1',
        output: '5 query SPL berguna',
    },
    {
        title: 'Sigma rules',
        theory: 'Format Sigma, pemetaan ke ATT&CK',
        lab: 'Tulis dan uji 3 Sigma rule',
        output: '8 rule terpetakan ATT&CK',
    },
    {
        title: 'Review dan istirahat',
        theory: 'Ulas catatan minggu 2',
        lab: 'BOTS lanjutan, 10 pertanyaan (opsional)',
        output: 'Ringkasan minggu 2, folder detection-rules/',
    },
    {
        title: 'Wireshark',
        theory: 'Filter, follow stream, protokol umum',
        lab: '1 PCAP di Malware-Traffic-Analysis.net',
        output: 'Incident report 1',
    },
    {
        title: 'Zeek dan Suricata',
        theory: 'Log Zeek, rule Suricata dasar',
        lab: 'Proses PCAP dengan Zeek/Suricata',
        output: 'Incident report 2',
    },
    {
        title: 'Phishing triage',
        theory: 'Header email, URL, attachment',
        lab: 'Analisis 3 sampel (urlscan, VirusTotal, MXToolbox)',
        output: 'Laporan analisis phishing',
    },
    {
        title: 'Malware dan threat intel',
        theory: 'IOC, hash, sandbox, false vs true positive',
        lab: 'ANY.RUN, AbuseIPDB, 1 lab CyberDefenders',
        output: 'Incident report 3',
    },
    {
        title: 'AWS security',
        theory: 'CloudTrail, GuardDuty, VPC Flow Logs',
        lab: 'flaws.cloud, aktifkan CloudTrail di akun sendiri',
        output: 'Catatan temuan flaws.cloud',
    },
    {
        title: 'Deteksi AWS dan Python IOC',
        theory: 'Aktivitas IAM mencurigakan, API VirusTotal/AbuseIPDB',
        lab: '1 skenario deteksi AWS, script IOC enrichment',
        output: 'Skenario AWS dan script IOC di GitHub',
    },
    {
        title: 'Review dan istirahat',
        theory: 'Ulas catatan minggu 3',
        lab: 'Investigasi tambahan (opsional)',
        output: 'Ringkasan minggu 3, 5 incident report',
    },
    {
        title: 'Anomaly detection 1',
        theory: 'Posisi tugas akhir sebagai use case SOC',
        lab: 'Rapikan pipeline log HTTP → preprocessing → model',
        output: 'Notebook/skrip bersih',
    },
    {
        title: 'Anomaly detection 2',
        theory: 'Alur alert → triage, false positive',
        lab: 'Evaluasi metrik dan analisis false positive',
        output: 'Halaman tentang pemakaian di SOC',
    },
    {
        title: 'Rapikan portofolio',
        theory: 'Struktur README yang baik',
        lab: 'Rapikan 5 repo project',
        output: 'README tiap project',
    },
    {
        title: 'Blog, CV, LinkedIn',
        theory: 'Metrik di CV, headline LinkedIn',
        lab: 'Tulis 1 artikel, perbarui CV dan LinkedIn',
        output: 'Artikel dan CV baru',
    },
    {
        title: 'Latihan wawancara 1',
        theory: 'Triage brute force, false vs true positive, phishing',
        lab: 'Jawab 15 pertanyaan secara lisan dan rekam',
        output: '15 jawaban ringkas',
    },
    {
        title: 'Wawancara 2 dan melamar',
        theory: 'IDS/IPS/SIEM/EDR, jelaskan home lab dan TA dalam 2 menit',
        lab: '15 pertanyaan lagi, kirim lamaran pertama',
        output: '30 pertanyaan dilatih, lamaran terkirim',
    },
    {
        title: 'Review akhir',
        theory: 'Ulas seluruh 4 minggu',
        lab: 'Cek checklist akhir roadmap',
        output: 'Ringkasan minggu 4',
    },
];
