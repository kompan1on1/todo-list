<?php 
use Facebook\WebDriver\Firefox\FirefoxOptions; 
use Facebook\WebDriver\Remote\DesiredCapabilities; 
use Facebook\WebDriver\Remote\RemoteWebDriver; 
use Facebook\WebDriver\Remote\WebDriverCapabilityType; 
use Facebook\WebDriver\WebDriverBy; 
use PHPUnit\Framework\TestCase; 

class TodoTest extends TestCase
{
    private $driver; 
    protected function setUp(): void 
    {
        $options = new FirefoxOptions(); 
        $capabilities = DesiredCapabilities::firefox(); 
        $capabilities->setCapability(FirefoxOptions::CAPABILITY, 
                                     $options);
        $this->driver = RemoteWebDriver::create(
            "http://127.0.0.1:4444/wd/hub",
            $capabilities 
        ); 
    }
    public function testRegisterCheck(): void 
    {
        $this->driver->get("http://127.0.0.1/Todo-list/register_view.php");
        $venel = $this->driver->findElement(WebDriverBy::name("login")); 
        $venel->sendKeys("Arthas"); 
        sleep(2); 

        $venel->submit(); 
        sleep(2); 

        $tdel = $this->driver->findElement(WebDriverBy::className('error'));
        $this->assertMatchesRegularExpression("/Заполните все поля/", $tdel->getText()); 
        sleep(3);

    }

    protected function tearDown(): void 
    {
        $this->driver->quit(); 
    }
}