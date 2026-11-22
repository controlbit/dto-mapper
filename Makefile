.PHONY: setup up down attach test check code-check clear profile

# USER VARIABLES / PROJECT VARIABLES
PHP_CONTAINER_NAME = php

DOCKER_COMPOSE = docker compose
DOCKER_COMPOSE_UP =  ${DOCKER_COMPOSE} up -d --force-recreate --remove-orphans
DOCKER_COMPOSE_BUILD = ${DOCKER_COMPOSE} build --no-cache
DOCKER_COMPOSE_DOWN =  ${DOCKER_COMPOSE} down
DOCKER_RUN_COMMAND = docker exec -it ${PHP_CONTAINER_NAME}

PHPUNIT = ./vendor/bin/phpunit -c ./phpunit.xml.dist
COV_CHECK = ./vendor/bin/coverage-check .analysis/phpunit/coverage/coverage.xml 75
INFECTION = ./vendor/bin/infection  --threads=1 --skip-initial-tests --coverage=.analysis/phpunit/coverage
PHP_STAN = ./vendor/bin/phpstan --memory-limit=1G
PHP_MD = ./vendor/bin/phpmd src/ text phpmd_ruleset.xml

PROFILE_SCRIPT = bin/profile-mapper.php
ITERATIONS = 20000

setup:
	${DOCKER_COMPOSE_BUILD} && \
	${DOCKER_COMPOSE_UP} && \
	${DOCKER_RUN_COMMAND} composer install

up:
	${DOCKER_COMPOSE_UP}

attach:
	${DOCKER_RUN_COMMAND} bash

down:
	${DOCKER_COMPOSE_DOWN}

test:
	php-ext-disable xdebug
	php-ext-enable pcov
	${PHPUNIT} --stop-on-failure && ${COV_CHECK} && \
	cp -f .analysis/phpunit/coverage/junit.xml .analysis/phpunit/coverage/phpunit.junit.xml && \
	${INFECTION} && \
	php-ext-disable pcov
	php-ext-enable xdebug

profile:
	# Live SPX profile of Mapper::map() (see bin/profile-mapper.php for the DTOs used).
	# Override iteration count with: make profile ITERATIONS=50000
	${DOCKER_RUN_COMMAND} sh -c ' \
		php-ext-disable xdebug && \
		php-ext-enable spx && \
		SPX_ENABLED=1 SPX_FP_LIVE=1 ITERATIONS=${ITERATIONS} php ${PROFILE_SCRIPT}; \
		php-ext-disable spx && \
		php-ext-enable xdebug \
	'

code-check:
	${PHP_STAN} && ${PHP_MD}

check: clear code-check test

clear:
	rm -rf vendor composer.lock .analysis .phpunit.result.cache && composer install

help:
	# Usage:
	#   make <target> [OPTION=value]
	#
	# Targets:
	#   setup ...........................Sets up docker & app
	#   up ..............................Up Docker
	#   down ............................Down Docker
	#   attach ..........................attaches to docker PHP container
	#   test ........................... Tests & infection testing
	#   profile ........................ Live SPX profile of the mapper hot path (ITERATIONS=n)
	#   code-check ..................... Complete code check
	#   check .......................... All checks before push
	#   clear .... ..................... Complete code check


