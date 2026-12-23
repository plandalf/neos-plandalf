<?php

require __DIR__ . '/../Classes/Markup.php';
use Plandalf\Neos\Markup;

function check($ok) {
	if (!$ok) {
		throw new RuntimeException('Failed line ' . debug_backtrace()[0]['line']);
	}
}
foreach (['evil.dev', 'foo.plandalf.dev@evil.com', 'x".plandalf.dev', 'plandalf.dev', '-x.plandalf.dev'] as $bad) {
	check(!Markup::host($bad));
}
foreach (['', '../bad', 'https://example.com/', '<script>', 'a"onclick="x'] as $bad) {
	check(!Markup::render('checkout', ['link' => $bad]));
	check(!Markup::render('timer', ['timer' => $bad]));
}
$b = Markup::render('checkout', ['link' => 'https://example.com/pay/item/?a=b', 'class' => '" bad="', 'label' => '<x>', 'timer' => 'sale'], 'test');
foreach (['present="item"', 'mode="test"', '&lt;x&gt;', '&quot;', 'apply-promo="sale"'] as $value) {
	check(str_contains($b, $value));
}
check(!str_contains($b, ' bad="'));
check(str_contains(Markup::render('embed', ['link' => 'x']), 'mount="x"'));
check(str_contains(Markup::render('timer', ['timer' => 'x']), 'frame="inline"'));

$autoload = __DIR__.'/../.sandbox/site/Packages/Libraries/autoload.php';
require is_file($autoload) ? $autoload : __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/../Classes/CheckoutHelper.php';
use Symfony\Component\Yaml\Yaml;
use Neos\Fusion\Core\ObjectTreeParser\ObjectTreeParser;
use Neos\Fusion\Core\FusionSourceCode;

$types = Yaml::parseFile('Configuration/NodeTypes.yaml');
$settings = Yaml::parseFile('Configuration/Settings.yaml')['Plandalf']['Neos'];
ObjectTreeParser::parse(FusionSourceCode::fromString(file_get_contents('Resources/Private/Fusion/Root.fusion')));
$helper = new Plandalf\Neos\CheckoutHelper();
$node = new class {
    public array $args = [];
    public function getProperty($name) { return $this->args[$name] ?? null; }
};
$all = '';
foreach (['BuyButton'=>'checkout','InlineCheckout'=>'embed','DeadlineTimer'=>'timer'] as $name=>$kind) {
    $type = $types['Plandalf.Neos:'.$name];
    check($type['ui']['group'] === 'plandalf');
    $node->args = ['link'=>'../bad','timer'=>'<bad>'];
    check($helper->element($kind,$node,$settings,false) === '');
    check(str_contains($helper->element($kind,$node,$settings,true),'slug'));
    $node->args = ['link'=>'photography-course-bundle-ZJqYbR5lP36','timer'=>'spring','label'=>'Join now'];
    $html = $helper->element($kind,$node,$settings,false);
    check(str_contains($html,'data-plandalf-'));
    check(!str_contains($helper->element($kind,$node,$settings,true),'data-plandalf'));
    check(!$helper->element($kind,$node,['host'=>'evil.com'],false));
    $all .= $html;
    echo $html, PHP_EOL;
    foreach ($type['properties'] as $key=>$property) {
        foreach ($property['ui']['inspector']['editorOptions']['values'] ?? [] as $value=>$item) {
            check($item['label'] !== '');
            $node->args[$key] = $value;
            check(str_contains($helper->element($kind,$node,$settings,false),$value === 'default' ? 'live' : $value));
        }
    }
}
$page = '<body>'.$all.'</body>';
$withScript = $helper->page($page,$settings,false);
check(substr_count($withScript,'plandalf-sdk.js') === 1);
check($helper->page($withScript,$settings,false) === $withScript);
check($helper->page($page,$settings,true) === $page);
check($helper->page('</body>',$settings,false) === '</body>');
$settings['loadOnEveryPage'] = true;
check(str_contains($helper->page('</body>',$settings,false),'script async'));
echo "Fusion, settings and rendering checks passed\n";
