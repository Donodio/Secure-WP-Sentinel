#!/usr/bin/env bash
# SecureWP Sentinel Build Script

set -e

PLUGIN_SLUG="securewp-sentinel"
BUILD_DIR="build_temp"
ZIP_NAME="${PLUGIN_SLUG}.zip"

echo "🚀 Starting Production Build for ${PLUGIN_SLUG}..."

# Clean previous builds
if [ -d "$BUILD_DIR" ]; then
	rm -rf "$BUILD_DIR"
fi
if [ -f "$ZIP_NAME" ]; then
	rm "$ZIP_NAME"
fi

# Create a temporary build directory
mkdir -p "$BUILD_DIR/$PLUGIN_SLUG"

echo "📂 Copying files..."
# Rsync everything except dev and hidden files
rsync -a --exclude=".*" \
         --exclude="build_temp" \
         --exclude="build.sh" \
         --exclude="tests" \
         --exclude="phpunit.xml.dist" \
         --exclude="phpcs.xml" \
         --exclude="node_modules" \
         --exclude="package.json" \
         --exclude="package-lock.json" \
         --exclude="composer.json" \
         --exclude="composer.lock" \
         --exclude="*.zip" \
         ./ "$BUILD_DIR/$PLUGIN_SLUG/"

# Optimize composer autoloader for production (removes dev-dependencies and generates ClassMap map).
if [ -f "composer.json" ]; then
    if command -v composer &> /dev/null; then
        echo "⚡ Optimizing standard PSR-4 ClassMap via Composer..."
        cd "$BUILD_DIR/$PLUGIN_SLUG/"
        composer install --no-dev --optimize-autoloader --no-interaction --quiet
        cd ../../
    else
        echo "⚠️ Composer command not found. Skipping classmap optimization."
    fi
fi

echo "📦 Zipping the plugin..."
cd "$BUILD_DIR"
zip -q -r "../$ZIP_NAME" "$PLUGIN_SLUG"
cd ..

# Cleanup build dir
rm -rf "$BUILD_DIR"

echo "✅ Build Complete: ${ZIP_NAME}"
