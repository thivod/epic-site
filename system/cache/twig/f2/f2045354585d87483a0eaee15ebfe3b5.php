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

/* admin.data.html.twig */
class __TwigTemplate_631e99ea54fbabd3dd2e6fa55f5016fe extends Template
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
        yield "<p>Clicking the button will reload server data (items, monsters, npcs, spells, towns, weapons).</p>
<p>It may take up to few minutes.</p>
<button id=\"reload_button\" class=\"btn btn-info\"><i class=\"fas fa-update\"></i>Reload</button>

<button id=\"spinner\" class=\"btn btn-info\" type=\"button\" disabled>
\t<span class=\"spinner-border spinner-border-sm\" role=\"status\" aria-hidden=\"true\"></span>
\tLoading...
</button>
<div style=\"height: 20px\"></div>

<div id=\"messages\"></div>

<style>
\t#spinner {
\t\tdisplay: none;
\t}
</style>
<script>
\t\$(function () {
\t\t\$('#reload_button').on('click', function (e) {
\t\t\t\$('#spinner').show();
\t\t\t\$('#reload_button').hide();

\t\t\t\$('[id^=success]').remove();
\t\t\t\$('#messages').append('<div id=\"success-1\"></div>');

\t\t\tperformInstall('";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("ADMIN_URL"), "html", null, true);
        yield "tools/reload_data.php');
\t\t});
\t})
</script>
<script type=\"text/javascript\" src=\"";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("BASE_URL"), "html", null, true);
        yield "tools/installer.js\"></script>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin.data.html.twig";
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
        return array (  77 => 31,  70 => 27,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin.data.html.twig", "C:\\xampp\\htdocs\\myaac-1.8.9\\system\\templates\\admin.data.html.twig");
    }
}
