<?php
require_once __DIR__ . '/../config/database.php';

use Facebook\WebDriver\Firefox\FirefoxOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverExpectedCondition;
use PHPUnit\Framework\TestCase;

class RegisterTest extends TestCase
{
    private $driver;

    protected function setUp(): void
    {
        $options = new FirefoxOptions();
        $capabilities = DesiredCapabilities::firefox();
        $capabilities->setCapability(
            FirefoxOptions::CAPABILITY,
            $options
        );
        $this->driver = RemoteWebDriver::create(
            'http://127.0.0.1:4444/wd/hub',
            $capabilities
        );
    }

    public function testSuccessfulRegistrationAndRedirect(): void
    {
        // 1. Открыть локальный URL страницы регистрации
        $this->driver->get('http://127.0.0.1/Todo-list/public/register.php?test_mode=1');
        usleep(500000);

        // 2. Найти поля формы и ввести данные с паузами
        $loginInput = $this->driver->findElement(WebDriverBy::name('login'));
        $loginInput->sendKeys('tiema');
        usleep(500000);

        $passInput = $this->driver->findElement(WebDriverBy::name('pass'));
        $passInput->sendKeys('tiema0013');
        usleep(500000);

        $repassInput = $this->driver->findElement(WebDriverBy::name('repass'));
        $repassInput->sendKeys('tiema0013');
        sleep(1);

        // 3. Отправить форму
        $repassInput->submit();
        sleep(1);

        // 4. Дождаться появления блока .success и проверить сообщение об успешной регистрации
        $successElement = $this->driver->findElement(WebDriverBy::className('success'));
        $this->assertNotNull($successElement, 'Блок .success не найден на странице');
        $this->assertStringContainsString('Регистрация прошла успешно', $successElement->getText());

        // 5. Убедиться, что на экране отображается таймер обратного отсчёта до редиректа (виден и содержит число)
        $countdownElement = $this->driver->findElement(WebDriverBy::id('countdown'));
        $this->assertNotNull($countdownElement, 'Элемент таймера #countdown не найден');
        $this->assertMatchesRegularExpression('/^\d+$/', $countdownElement->getText());

        // 6. Дождаться автоматического редиректа на страницу входа (login.php) и проверить смену URL
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::urlContains('login.php')
        );

        $currentUrl = $this->driver->getCurrentUrl();
        $this->assertStringContainsString('login.php', $currentUrl);

        sleep(1);
    }

    protected function tearDown(): void
    {
        if ($this->driver !== null) {
            $this->driver->quit();
        }
    }
}
