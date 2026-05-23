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

/* account.characters.delete.html.twig */
class __TwigTemplate_4351de3e2d68c5015c622c498490aa07 extends Template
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
        yield "To delete a character enter the name of the character and your password.<br/><br/>
";
        // line 2
        $context["title"] = "Delete Character";
        // line 3
        $context["background"] = $this->env->getFunction('config')->getCallable()("darkborder");
        // line 4
        $context["content"] = new Markup("<table style=\"width:100%;\">
\t<tr>
\t\t<td class=\"LabelV\">
\t\t\t<label for=\"delete_name\">Character Name:</label>
\t\t</td>
\t\t<td style=\"width:90%;\">
\t\t\t<input form=\"form\" id=\"delete_name\" name=\"delete_name\" value=\"\" size=\"30\" maxlength=\"29\"/>
\t\t</td>
\t</tr>
\t<tr>
\t\t<td class=\"LabelV\">
\t\t\t<label for=\"delete_password\">Password:</label>
\t\t</td>
\t\t<td>
\t\t\t<input form=\"form\" type=\"password\" id=\"delete_password\" name=\"delete_password\" size=\"30\" maxlength=\"29\"/>
\t\t</td>
\t</tr>
</table>
", $this->env->getCharset());
        // line 24
        yield from $this->loadTemplate("tables.headline.html.twig", "account.characters.delete.html.twig", 24)->unwrap()->yield($context);
        // line 25
        yield "<br/>
<table style=\"width:100%\">
\t<tr align=\"center\">
\t\t<td>
\t\t\t<table border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
\t\t\t\t<tr>
\t\t\t\t\t<td style=\"border:0;\">
\t\t\t\t\t\t<form id=\"form\" action=\"";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/characters/delete"), "html", null, true);
        yield "\" method=\"post\">
\t\t\t\t\t\t\t";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('csrf')->getCallable()(), "html", null, true);
        yield "
\t\t\t\t\t\t\t<input type=\"hidden\" name=\"deletecharactersave\" value=\"1\"/>
\t\t\t\t\t\t\t";
        // line 35
        yield Twig\Extension\CoreExtension::include($this->env, $context, "buttons.submit.html.twig");
        yield "
\t\t\t\t\t\t</form>
\t\t\t\t\t</td>
\t\t\t\t</tr>
\t\t\t</table>
\t\t</td>
\t\t<td>
\t\t\t<table border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
\t\t\t\t<tr>
\t\t\t\t\t<td style=\"border:0;\">
\t\t\t\t\t\t<form action=\"";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/manage"), "html", null, true);
        yield "\" method=\"post\">
\t\t\t\t\t\t\t";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('csrf')->getCallable()(), "html", null, true);
        yield "
\t\t\t\t\t\t\t";
        // line 47
        yield Twig\Extension\CoreExtension::include($this->env, $context, "buttons.back.html.twig");
        yield "
\t\t\t\t\t\t</form>
\t\t\t\t\t</td>
\t\t\t\t</tr>
\t\t\t</table>
\t\t</td>
\t</tr>
</table>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "account.characters.delete.html.twig";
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
        return array (  110 => 47,  106 => 46,  102 => 45,  89 => 35,  84 => 33,  80 => 32,  71 => 25,  69 => 24,  49 => 4,  47 => 3,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "account.characters.delete.html.twig", "C:\\xampp\\htdocs\\myaac-1.8.9\\system\\templates\\account.characters.delete.html.twig");
    }
}
