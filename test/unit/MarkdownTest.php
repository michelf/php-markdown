<?php

class MarkdownTest extends \PHPUnit\Framework\TestCase
{
	public function inlineLinkTextProvider()
	{
		$cases = array(
			array('[*a* & `<b>`](x)', '<p><a href="x"><em>a</em> &amp; <code>&lt;b&gt;</code></a></p>'),
			array('[`*a*` \\*b\\*](x)', '<p><a href="x"><code>*a*</code> &#42;b&#42;</a></p>'),
			array('[a\\\\*b*](x)', '<p><a href="x">a&#92;<em>b</em></a></p>'),
			array('[&amp;lt;](x)', '<p><a href="x">&amp;lt;</a></p>'),
		);
		$data = array();
		foreach (array('Michelf\Markdown', 'Michelf\MarkdownExtra') as $class) {
			foreach ($cases as $case) {
				$data[] = array($class, $case[0], $case[1]);
			}
		}
		return $data;
	}

	/**
	 * @dataProvider inlineLinkTextProvider
	 */
	public function testInlineLinkText($class, $markdown, $expected)
	{
		$this->assertSame($expected, trim($class::defaultTransform($markdown)));
	}
}
