#!/bin/sh

# Exit on error, treat unset variables as errors, and print commands
set -eux

# ==============================================================================
# 1. VALIDATE REQUIRED ENVIRONMENT VARIABLES
# ==============================================================================
# Check that all necessary variables are passed from the GitLab CI environment.
if [ -z "$HARBOR_URL" ] || \
   [ -z "$HARBOR_USERNAME" ] || \
   [ -z "$HARBOR_PASSWORD" ] || \
   [ -z "$IMAGE_BASE_NAME" ] || \
#if   [ -z "$IMAGE_BASE_NAME" ] || \
   [ -z "$IMAGE_TAG" ] || \
   [ -z "$BUILD_STAGE_TARGET" ] || \
   [ -z "$CI_COMMIT_REF_SLUG" ]; then
  echo "ERROR: One or more required environment variables are not set."
  exit 1
fi

# ==============================================================================
# 2. LOGIN TO CONTAINER REGISTRY
# ==============================================================================
echo "Logging in to $HARBOR_URL..."
echo "$HARBOR_PASSWORD" | docker login -u "$HARBOR_USERNAME" --password-stdin "$HARBOR_URL"

# ==============================================================================
# 3. DEFINE IMAGE NAMES AND CACHE SOURCES
# ==============================================================================
# The full name of the image we are building
IMAGE_NAME="$IMAGE_BASE_NAME:$IMAGE_TAG"

# Potential cache sources
CACHE_IMAGE_TAG="$IMAGE_NAME-cache"
CACHE_IMAGE_BRANCH="$IMAGE_BASE_NAME:$CI_COMMIT_REF_SLUG-cache"
CACHE_IMAGE_TEST_TAG="$IMAGE_BASE_NAME:$CI_COMMIT_REF_SLUG-test-cache"

CACHE_TARGET_BRANCH=""

if [ -n "${CI_MERGE_REQUEST_TARGET_BRANCH_NAME:-}" ]; then

    TARGET_SLUG=$(echo "$CI_MERGE_REQUEST_TARGET_BRANCH_NAME" | tr '[:upper:]' '[:lower:]' | sed 's/[^a-z0-9]/-/g' | sed 's/^-//' | sed 's/-$//')

    if [ "$BUILD_STAGE_TARGET" = "test" ]; then
        CACHE_TARGET_BRANCH="$IMAGE_BASE_NAME:$TARGET_SLUG-test-cache"
    else
        CACHE_TARGET_BRANCH="$IMAGE_BASE_NAME:$TARGET_SLUG-cache"
    fi
    echo "Utilisation du cache de la branche cible : $CACHE_TARGET_BRANCH"
fi

echo "Building image: $IMAGE_NAME"
echo "Using cache sources: $CACHE_IMAGE_TAG, $CACHE_IMAGE_BRANCH, $CACHE_IMAGE_TEST_TAG, $CACHE_TARGET_BRANCH"

if [ -z "${ADDIN_OUTLOOK_IMAGE_NAME:-}" ]; then
  echo "Variable ADDIN_OUTLOOK_IMAGE_NAME is empty or undefined"
  ADDIN_OUTLOOK_IMAGE_NAME=""
fi
if [ -n "$ADDIN_OUTLOOK_IMAGE_NAME" ]; then
  echo "Pulling Outlook addin image..."
  docker pull $ADDIN_OUTLOOK_IMAGE_NAME || true
fi

# ==============================================================================
# 4. DETERMINE EXTRA TAGS
# ==============================================================================
# Prepare an empty variable for additional tags
EXTRA_TAG_ARGS=""

case "$IMAGE_TAG" in
  *-RC*)
    echo "Release Candidate detected. Adding 'RC' tag."
    EXTRA_TAG_ARGS="-t $IMAGE_BASE_NAME:RC"
    ;;
  "$LATEST_MAJOR".*)
    echo "Tag matches the latest major version ($LATEST_MAJOR). Adding 'latest' tag."
    EXTRA_TAG_ARGS="-t $IMAGE_BASE_NAME:latest"
    ;;
  *)
    echo "No special tags needed."
    ;;
esac

# ==============================================================================
# 5. BUILD AND PUSH THE IMAGE
# ==============================================================================
echo "Starting Docker build..."

BUILD_CMD="docker buildx build \
  --target \"$BUILD_STAGE_TARGET\" \
  --cache-from \"type=registry,ref=$CACHE_IMAGE_TAG\" \
  --cache-from \"type=registry,ref=$CACHE_IMAGE_BRANCH\" \
  --cache-from \"type=registry,ref=$CACHE_IMAGE_TEST_TAG\""

if [ -n "$CACHE_TARGET_BRANCH" ]; then
  BUILD_CMD="$BUILD_CMD --cache-from \"type=registry,ref=$CACHE_TARGET_BRANCH\""
fi

BUILD_CMD="$BUILD_CMD \
  --cache-to type=registry,ref=$CACHE_IMAGE_TAG,mode=max \
  -t \"$IMAGE_NAME\" \
  $EXTRA_TAG_ARGS"

if [ -n "${ADDIN_OUTLOOK_IMAGE_NAME:-}" ]; then
  BUILD_CMD="$BUILD_CMD --build-arg ADDIN_OUTLOOK_IMAGE=$ADDIN_OUTLOOK_IMAGE_NAME"
fi

BUILD_CMD="$BUILD_CMD --push ."

echo "Executing build..."
eval "$BUILD_CMD"

echo "✅ Build and push complete!"
