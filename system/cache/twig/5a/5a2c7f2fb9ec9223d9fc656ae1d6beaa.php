<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* gesior-shop-system/points.html.twig */
class __TwigTemplate_305e73b8b21c65255cca971c6724564b extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<div class=\"main-box\">
\t";
        // line 2
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["enabled"] ?? null), "paypal", [], "any", false, false, false, 2)) {
            // line 3
            yield "\t\t<div class=\"floating-box\">
\t\t\t<div class=\"floating-logo-box\">
\t\t\t\t<a href=\"?subtopic=points&system=paypal\" title=\"Gain with PayPal\"><img class=\"floating-logo\" src=\"images/shop-system/paypal.gif\" border=\"0\" /></a><br/>
\t\t\t</div>
\t\t\t<div class=\"info-box\">
\t\t\t\tCredit card, paypal.<br/>
\t\t\t\t<b>";
            // line 9
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "paypal", [], "any", false, false, false, 9), "currency_code", [], "any", false, false, false, 9), "html", null, true);
            yield "</b>
\t\t\t</div>
\t\t\t<div class=\"info-box\">
\t\t\t\tALL COUNTRIES!
\t\t\t</div>
\t\t</div>
\t";
        }
        // line 16
        yield "\t";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["enabled"] ?? null), "fortumo", [], "any", false, false, false, 16)) {
            // line 17
            yield "\t\t<div class=\"floating-box\">
\t\t\t<div class=\"floating-logo-box\">
\t\t\t\t<script src=\"https://assets.fortumo.com/fmp/fortumopay.js\" type=\"text/javascript\"></script>
\t\t\t\t<a id=\"fmp-button\" href=\"#\" rel=\"";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "fortumo", [], "any", false, false, false, 20), "service_id", [], "any", false, false, false, 20), "html", null, true);
            yield "/";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["account_logged"] ?? null), "getId", [], "method", false, false, false, 20), "html", null, true);
            yield "\">
\t\t\t\t\t<img class=\"floating-logo\" src=\"https://assets.fortumo.com/fmp/fortumopay_150x50_red.png\" width=\"150\" height=\"50\" alt=\"Mobile Payments by Fortumo\" border=\"0\" />
\t\t\t\t</a><br/>
\t\t\t</div>
\t\t\t<div class=\"info-box\">
\t\t\t\tSMS.<br/>
\t\t\t\t<b>ALL CURRENCIES</b>
\t\t\t</div>
\t\t\t<div class=\"info-box\">
\t\t\t\tALL COUNTRIES!
\t\t\t</div>
\t\t</div>
\t";
        }
        // line 33
        yield "\t";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["enabled"] ?? null), "cryptobox", [], "any", false, false, false, 33)) {
            // line 34
            yield "\t\t<div class=\"floating-box\">
\t\t\t<div class=\"floating-logo-box\">
\t\t\t\t<a href=\"?subtopic=points&system=cryptobox\" title=\"Pay with Crypto Coins\"><img class=\"floating-logo\" src=\"images/shop-system/gourl.png\" border=\"0\" /></a><br/>
\t\t\t</div>
\t\t\t<div class=\"info-box\">
\t\t\t\t<b>BitCoins</b>
\t\t\t</div>
\t\t\t<div class=\"info-box\">
\t\t\t\tALL COUNTRIES!
\t\t\t</div>
\t\t</div>
\t";
        }
        // line 46
        yield "\t";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["enabled"] ?? null), "daopay", [], "any", false, false, false, 46)) {
            // line 47
            yield "\t\t<div class=\"floating-box\">
\t\t\t<div class=\"floating-logo-box\">
\t\t\t\t<a href=\"?subtopic=points&system=daopay\" title=\"Gain with DaoPay (EUR)\"><img class=\"floating-logo\" src=\"images/shop-system/daopay.gif\" border=\"0\" /></a><br/>
\t\t\t</div>
\t\t\t<div class=\"info-box\">
\t\t\t\tSMS, phone call.<br/>
\t\t\t\t<b>EUR</b>
\t\t\t</div>
\t\t\t<div class=\"info-box\">
\t\t\t\tALL COUNTRIES!
\t\t\t</div>
\t\t</div>
\t";
        }
        // line 60
        yield "\t";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["enabled"] ?? null), "pagseguro", [], "any", false, false, false, 60)) {
            // line 61
            yield "\t\t<div class=\"floating-box\">
\t\t\t<div class=\"floating-logo-box\">
\t\t\t\t<a href=\"?subtopic=points&system=pagseguro\" title=\"Pay with PagSeguro (BRL)\"><img class=\"floating-logo\" src=\"images/shop-system/pagseguro.png\" style=\"width: 260px; heigth: 80px;\" border=\"0\" /></a><br/>
\t\t\t</div>
\t\t\t<div class=\"info-box\">
\t\t\t\t<b>BRL</b>
\t\t\t</div>
\t\t\t<div class=\"info-box\">
\t\t\t\tBRAZIL!
\t\t\t</div>
\t\t</div>
\t";
        }
        // line 73
        yield "\t";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["enabled"] ?? null), "dotpay", [], "any", false, false, false, 73)) {
            // line 74
            yield "\t\t<div class=\"floating-box\">
\t\t\t<div class=\"floating-logo-box\">
\t\t\t\t<a href=\"?subtopic=points&system=dotpay\" title=\"Zapłać poprzez SMS lub przelewem - POLSKA/POLAND (PLN)\"><img class=\"floating-logo\" src=\"images/shop-system/dotpay.png\" border=\"0\" /></a><br/>
\t\t\t</div>
\t\t\t<div class=\"info-box\">
\t\t\t\tSMS, przelew.<br/>
\t\t\t\t<b>PLN</b><br/>
\t\t\t\tDla graczy z Polski.
\t\t\t</div>
\t\t\t<div class=\"info-box\">
\t\t\t\tONLY POLAND!
\t\t\t</div>
\t\t</div>
\t";
        }
        // line 88
        yield "</div>
<style>
.main-box {
\tmargin: 0 auto;
\t display: inline-block;
    height: 100%;
}
.floating-box {
\tfloat: left;
\tmargin-left: 30px;
}
.floating-logo-box {
\theight: 120px;
\tline-height:8em;
}
.floating-logo {
\tvertical-align: bottom;
}
.info-box {
\theight: 70px;
\ttext-align: center;
}
</style>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "gesior-shop-system/points.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  162 => 88,  146 => 74,  143 => 73,  129 => 61,  126 => 60,  111 => 47,  108 => 46,  94 => 34,  91 => 33,  73 => 20,  68 => 17,  65 => 16,  55 => 9,  47 => 3,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "gesior-shop-system/points.html.twig", "C:\\xampp\\htdocs\\myaac-1.8.9\\system\\templates\\gesior-shop-system\\points.html.twig");
    }
}
