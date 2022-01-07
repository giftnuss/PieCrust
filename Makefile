
.PHONY: check cover fix test

PHP=php
PHPUNIT=./vendor/bin/phpunit
BROWSER=firefox

check:
	$(PHP) ./vendor/bin/phpcs --standard=vendor/spryker/code-sniffer/Spryker/ruleset.xml ./

cover:
	$(PHP) -d zend_extension=xdebug $(PHPUNIT) -c tests/phpunit.xml \
	    --coverage-html cover --whitelist src
	$(BROWSER) cover/index.html

test:
	$(PHP) ./vendor/bin/phpunit -c tests/phpunit.xml

fix:
	$(PHP) ./vendor/bin/phpcbf --standard=vendor/spryker/code-sniffer/Spryker/ruleset.xml ./

