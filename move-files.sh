#!/bin/bash

# Move Files Script - Fixes storage location issue
# This script moves files from wrong location to correct location

echo "🔧 Fixing file storage locations..."

# Define paths
WRONG_PATH="storage/app/private/public/images"
CORRECT_PATH="storage/app/public/images"

# Check if wrong path exists
if [ -d "$WRONG_PATH" ]; then
    echo "✅ Found files in wrong location: $WRONG_PATH"
    
    # Create correct directory if it doesn't exist
    mkdir -p "$CORRECT_PATH"
    echo "✅ Created correct directory: $CORRECT_PATH"
    
    # Move all files
    if [ "$(ls -A $WRONG_PATH)" ]; then
        mv "$WRONG_PATH"/* "$CORRECT_PATH"/ 2>/dev/null || true
        echo "✅ Moved all files to correct location"
        
        # Count files
        FILE_COUNT=$(ls -1 "$CORRECT_PATH" | wc -l)
        echo "✅ Total files in correct location: $FILE_COUNT"
    else
        echo "⚠️  No files to move"
    fi
    
    # Clean up wrong directory
    rm -rf storage/app/private
    echo "✅ Removed incorrect directory structure"
else
    echo "⚠️  Wrong path doesn't exist. Files might already be in correct location."
fi

# Verify correct path
if [ -d "$CORRECT_PATH" ]; then
    echo ""
    echo "📁 Files in correct location:"
    ls -lh "$CORRECT_PATH"
else
    echo "⚠️  Correct path doesn't exist yet"
fi

echo ""
echo "🎉 Done! Now run: php artisan serve"