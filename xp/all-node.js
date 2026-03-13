const fs = require("fs");
const path = require("path");

const ROOT = "./";

const STRUCTURE = {
    // Folders
    "App": { path: "app" },
    "Bootstrap": { path: "bootstrap" },
    "Config": { path: "config" },
    "Database": { path: "database" },
    "Public": { path: "public" },
    "Resources": { path: "resources" },
    "Routes": { path: "routes" },
    "Storage": { path: "storage" },
    "Tests": { path: "tests" },
    // "Vendor": { path: "vendor" },
    // "Node Modules": { path: "node_modules" },

    // Root Files
    "Artisan": { path: "artisan" },
    "PHPUnit": { path: "phpunit.xml" },
    "Composer JSON": { path: "composer.json" },
    "Composer Lock": { path: "composer.lock" },
    "Package JSON": { path: "package.json" },
    "Package Lock": { path: "package-lock.json" },
    "PostCSS Config": { path: "postcss.config.js" },
    "Tailwind Config": { path: "tailwind.config.js" },
    "Vite Config": { path: "vite.config.js" },
    "README": { path: "README.md" },
    "README API": { path: "README.api.md" },
    "README Dev": { path: "README.dev.md" },
    "Changelog": { path: "CHANGELOG.md" },
    "Contributing": { path: "CONTRIBUTING.md" },
    "License": { path: "LICENSE" },
    "Env": { path: ".env" },
    "Env Testing": { path: ".env.testing" },
    "Env example": { path: ".env.example" },
};

const IGNORE = /node_modules|\.git|vendor|\.idea|\.vscode|\.DS_Store|Thumbs\.db/;

/**
 * Membaca konten file dengan aman. Melewati file binary dan yang terlalu besar.
 * @param {string} filePath - Jalur absolut ke file.
 * @returns {string}
 */
function readFileContent(filePath) {
    const BINARY_EXTENSIONS = /\.(jpg|jpeg|png|gif|ico|svg|woff|woff2|ttf|eot|otf|mp3|mp4|webm|pdf|zip|tar|gz|rar|exe|dll|so|dylib)$/i;
    if (BINARY_EXTENSIONS.test(filePath)) {
        return "[Konten dilewati - file binary]";
    }

    try {
        const stats = fs.statSync(filePath);
        // Lewati jika file lebih besar dari 1MB
        if (stats.size > 1024 * 1024) {
            return "[Konten dilewati - file terlalu besar]";
        }
        return fs.readFileSync(filePath, "utf8");
    } catch (error) {
        return `[Gagal membaca file: ${error.message}]`;
    }
}

/**
 * Fungsi rekursif untuk memindai direktori dan membangun struktur pohon.
 * Ini adalah pengganti library 'directory-tree'.
 * @param {string} dirPath - Jalur absolut ke direktori yang akan dipindai.
 * @returns {Array} - Array berisi objek file dan direktori.
 */
function scanDirectoryRecursive(dirPath) {
    const results = [];

    try {
        // Baca semua item di dalam direktori
        const items = fs.readdirSync(dirPath);

        for (const item of items) {
            const fullPath = path.join(dirPath, item);
            const relativePath = path.relative(ROOT, fullPath).replace(/\\/g, "/");

            // Lewati item yang cocok dengan regex IGNORE
            if (IGNORE.test(relativePath)) {
                continue;
            }

            const stats = fs.lstatSync(fullPath);

            if (stats.isDirectory()) {
                // Jika ini direktori, panggil fungsi ini secara rekursif
                results.push({
                    name: item,
                    type: "directory",
                    path: relativePath,
                    children: scanDirectoryRecursive(fullPath)
                });
            } else {
                // Jika ini file, baca kontennya
                results.push({
                    name: item,
                    type: "file",
                    path: relativePath,
                    content: readFileContent(fullPath)
                });
            }
        }
    } catch (error) {
        console.error(`❌ Error saat memindai direktori ${dirPath}:`, error.message);
    }

    return results;
}

/**
 * Memproses path yang didefinisikan dalam STRUCTURE.
 * @param {string} dirPath - Jalur relatif dari ROOT.
 * @param {string} name - Nama kunci dari STRUCTURE.
 * @returns {object|null}
 */
function processDirectory(dirPath, name) {
    const fullPath = path.join(ROOT, dirPath);

    if (!fs.existsSync(fullPath)) {
        console.log(`⚠️  Dilewati (tidak ditemukan): ${name} di ${dirPath}`);
        return null;
    }

    const stats = fs.lstatSync(fullPath);

    if (stats.isFile()) {
        // Jika ini adalah file, proses langsung
        return {
            name: name,
            type: "file",
            path: dirPath,
            content: readFileContent(fullPath)
        };
    }

    if (stats.isDirectory()) {
        // Jika ini direktori, gunakan fungsi rekursif baru
        console.log(`🔍 Memindai direktori: ${dirPath}...`);
        const children = scanDirectoryRecursive(fullPath);
        return {
            name: name,
            type: "directory",
            path: dirPath,
            children: children
        };
    }

    return null;
}

// --- Eksekusi Utama ---
const output = {
    project: "Laravel All Directory Structure",
    generated_at: new Date().toISOString(),
    root_path: path.resolve(ROOT),
    structure: {}
};

console.log("🚀 Mulai memindai struktur proyek Laravel...");

for (const [key, config] of Object.entries(STRUCTURE)) {
    const result = processDirectory(config.path, key);
    if (result) {
        output.structure[key] = result;
        console.log(`✅ Selesai memproses: ${key}`);
    }
}

// Simpan hasil ke file JSON
const outputFile = "laravel-all-structure.json";
fs.writeFileSync(outputFile, JSON.stringify(output, null, 2), "utf8");

console.log(`\n🎉 Selesai! Struktur lengkap folder 'all' beserta konten file telah disimpan ke: ${outputFile}`);
console.log("\n📁 Struktur yang termasuk dalam output:");
Object.keys(output.structure).forEach(key => {
    console.log(`   • ${key}`);
});