const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');

// Generate build information
const buildInfo = {
  buildTimestamp: Math.floor(Date.now() / 1000).toString(),
  branch: ''
};

// Retrieve Git information if possible
try {
  buildInfo.branch = execSync('git rev-parse --abbrev-ref HEAD').toString().trim();
} catch (e) {
  console.error('Unable to retrieve Git information');
}

// Ensure the assets directory exists
const assetsDir = path.join(__dirname, 'src', 'frontend', 'assets');
if (!fs.existsSync(assetsDir)) {
  fs.mkdirSync(assetsDir, { recursive: true });
}

// Write the build-info.json file
const buildInfoPath = path.join(assetsDir, 'build-info.json');
fs.writeFileSync(buildInfoPath, JSON.stringify(buildInfo, null, 2));

console.log(`### Build information generated: \n${JSON.stringify(buildInfo)}\n`);