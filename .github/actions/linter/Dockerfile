FROM ghcr.io/super-linter/super-linter:slim-v9

# hadolint ignore=DL3018
RUN apk update && apk upgrade --no-cache && apk add --no-cache \
	php85-xml \
	php85-session \
	php85-fileinfo \
	php85-pdo
