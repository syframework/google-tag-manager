<?php
use PHPUnit\Framework\TestCase;
use Sy\Component\Html\Page;
use Sy\Component\Web\GoogleTagManager;

class GoogleTagManagerTest extends TestCase {

	public function testConstruct() {
		$page = new Page();
		$page->addBody(new GoogleTagManager('GTM-123456'));
		$this->assertEquals($this->minify(file_get_contents(__DIR__ . '/result.html')), $this->minify(strval($page)));
	}

	public function testInjectsTheContainerInTheHead() {
		$html = $this->render('GTM-123456');
		$this->assertMatchesRegularExpression('/<head>.*<script type="text\/javascript">.*GTM-123456.*<\/script>.*<\/head>/s', $html);
	}

	public function testRendersTheNoscriptFallback() {
		$html = $this->render('GTM-123456');
		$this->assertStringContainsString('<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-123456"', $html);
	}

	public function testUsesTheGivenContainerId() {
		$html = $this->render('GTM-ABC');
		$this->assertStringNotContainsString('GTM-123456', $html);
		$this->assertStringContainsString("'GTM-ABC'", $html);
	}

	private function render($id) {
		$page = new Page();
		$page->addBody(new GoogleTagManager($id));
		return strval($page);
	}

	private function minify($code) {
		$code = str_replace(array("\t", "\r", "\n"), '', $code);
		$code = preg_replace('/\s+/', ' ', $code);
		$code = str_replace(array('> <'), '', $code);
		return trim($code);
	}

}
