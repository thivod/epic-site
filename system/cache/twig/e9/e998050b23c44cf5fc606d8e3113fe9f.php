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

/* account.characters.create.html.twig */
class __TwigTemplate_a3e577af9b7f757b2761b9e2328449fc extends Template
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
        yield "Please choose a name";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "character_samples", [], "any", false, false, false, 1)) > 1)) {
            yield ", vocation";
        }
        // line 2
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "character_towns", [], "any", false, false, false, 2)) > 1)) {
            yield ", town";
        }
        // line 3
        yield " and sex for your character. <br/>
In any case the name must not violate the naming conventions stated in the <a href=\"?subtopic=rules\" target=\"_blank\" >";
        // line 4
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "lua", [], "any", false, false, false, 4), "serverName", [], "any", false, false, false, 4), "html", null, true);
        yield " Rules</a>, or your character might get deleted or name locked.
";
        // line 5
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["account_logged"] ?? null), "getPlayersList", [true], "method", false, false, false, 5)) >= $this->env->getFunction('setting')->getCallable()("core.characters_per_account"))) {
            // line 6
            yield "<b><span style=\"color: red\"> You have maximum number of characters per account on your account. Delete one before you make new.</span></b>
";
        }
        // line 8
        yield "<br/><br/>
<div class=\"TableContainer\">
\t<table class=\"Table3\" cellpadding=\"0\" cellspacing=\"0\">
\t\t<div class=\"CaptionContainer\">
\t\t\t<div class=\"CaptionInnerContainer\">
\t\t\t\t<span class=\"CaptionEdgeLeftTop\" style=\"background-image:url(";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["template_path"] ?? null), "html", null, true);
        yield "/images/content/box-frame-edge.gif);\"></span>
\t\t\t\t<span class=\"CaptionEdgeRightTop\" style=\"background-image:url(";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["template_path"] ?? null), "html", null, true);
        yield "/images/content/box-frame-edge.gif);\"></span>
\t\t\t\t<span class=\"CaptionBorderTop\" style=\"background-image:url(";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["template_path"] ?? null), "html", null, true);
        yield "/images/content/table-headline-border.gif);\"></span>
\t\t\t\t<span class=\"CaptionVerticalLeft\" style=\"background-image:url(";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["template_path"] ?? null), "html", null, true);
        yield "/images/content/box-frame-vertical.gif);\"></span>
\t\t\t\t<div class=\"Text\" >Create Character</div>
\t\t\t\t<span class=\"CaptionVerticalRight\" style=\"background-image:url(";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["template_path"] ?? null), "html", null, true);
        yield "/images/content/box-frame-vertical.gif);\"></span>
\t\t\t\t<span class=\"CaptionBorderBottom\" style=\"background-image:url(";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["template_path"] ?? null), "html", null, true);
        yield "/images/content/table-headline-border.gif);\"></span>
\t\t\t\t<span class=\"CaptionEdgeLeftBottom\" style=\"background-image:url(";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["template_path"] ?? null), "html", null, true);
        yield "/images/content/box-frame-edge.gif);\"></span>
\t\t\t\t<span class=\"CaptionEdgeRightBottom\" style=\"background-image:url(";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["template_path"] ?? null), "html", null, true);
        yield "/images/content/box-frame-edge.gif);\"></span>
\t\t\t</div>
\t\t</div>
\t\t<tr>
\t\t\t<td>

\t\t\t\t";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('hook')->getCallable()($context, "HOOK_ACCOUNT_CREATE_CHARACTER_BEFORE_FIRST_TABLE"), "html", null, true);
        yield "

\t\t\t\t<div class=\"InnerTableContainer\">
\t\t\t\t\t<table style=\"width:100%;\">
\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t<div class=\"TableShadowContainerRightTop\">
\t\t\t\t\t\t\t\t\t<div class=\"TableShadowRightTop\" style=\"background-image:url(";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["template_path"] ?? null), "html", null, true);
        yield "/images/content/table-shadow-rt.gif);\"></div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"TableContentAndRightShadow\" style=\"background-image:url(";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["template_path"] ?? null), "html", null, true);
        yield "/images/content/table-shadow-rm.gif);\">
\t\t\t\t\t\t\t\t\t<div class=\"TableContentContainer\">
\t\t\t\t\t\t\t\t\t\t<table class=\"TableContent\" width=\"100%\">
\t\t\t\t\t\t\t\t\t\t\t<tr class=\"LabelH\">
\t\t\t\t\t\t\t\t\t\t\t\t<td style=\"width:50%;\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<span>Name</span>
\t\t\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t\t\t\t\t\t<span>Sex</span>
\t\t\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t\t\t\t<tr class=\"Odd\">
\t\t\t\t\t\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t\t\t\t\t\t<input form=\"form\" name=\"name\" id=\"character_name\" value=\"";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["name"] ?? null), "html", null, true);
        yield "\" size=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('setting')->getCallable()("core.create_character_name_max_length"), "html", null, true);
        yield "\" maxlength=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('setting')->getCallable()("core.create_character_name_max_length"), "html", null, true);
        yield "\" >
\t\t\t\t\t\t\t\t\t\t\t\t\t<img id=\"character_indicator\" src=\"images/global/general/";
        // line 50
        if (( !($context["save"] ?? null) || CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "name", [], "any", true, true, false, 50))) {
            yield "n";
        }
        yield "ok.gif\" />
\t\t\t\t\t\t\t\t\t\t\t\t\t<br/>
\t\t\t\t\t\t\t\t\t\t\t\t\t<span style=\"font-size: 10px\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"character_error\">";
        // line 53
        if (( !($context["save"] ?? null) || CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "name", [], "any", true, true, false, 53))) {
            yield "Please enter your character name.";
        }
        yield "</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t</span>
\t\t\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t\t\t\t\t\t";
        // line 57
        $context["i"] = 0;
        // line 58
        yield "\t\t\t\t\t\t\t\t\t\t\t\t\t";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::reverse($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "genders", [], "any", false, false, false, 58), true));
        foreach ($context['_seq'] as $context["id"] => $context["gender"]) {
            // line 59
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t";
            $context["i"] = (($context["i"] ?? null) + 1);
            // line 60
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t<input form=\"form\" type=\"radio\" name=\"sex\" id=\"sex";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["i"] ?? null), "html", null, true);
            yield "\" value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["id"], "html", null, true);
            yield "\"";
            if (( !(null === ($context["sex"] ?? null)) && (($context["sex"] ?? null) == $context["id"]))) {
                yield " checked=\"checked\"";
            }
            // line 61
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t><label for=\"sex";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["i"] ?? null), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::lower($this->env->getCharset(), $context["gender"]), "html", null, true);
            yield "</label><br/>
\t\t\t\t\t\t\t\t\t\t\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['id'], $context['gender'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 63
        yield "\t\t\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t\t\t</table>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t</tr>
\t\t\t\t\t</table>
\t\t\t\t</div>

\t\t\t\t";
        // line 73
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('hook')->getCallable()($context, "HOOK_ACCOUNT_CREATE_CHARACTER_BEFORE_VOCATION"), "html", null, true);
        yield "

\t\t\t\t<div class=\"InnerTableContainer\">
\t\t\t\t\t<table style=\"width: 100%;\">
\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t";
        // line 78
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "character_samples", [], "any", false, false, false, 78)) > 1)) {
            // line 79
            yield "\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t<table class=\"TableContent\" width=\"100%\">
\t\t\t\t\t\t\t\t\t<tr class=\"Odd\" valign=\"top\">
\t\t\t\t\t\t\t\t\t\t<td width=\"160\"><br/><b>Select your vocation:</b></td>
\t\t\t\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t\t\t\t<table class=\"TableContent\" width=\"100%\" >
\t\t\t\t\t\t\t\t\t\t\t\t";
            // line 85
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "character_samples", [], "any", false, false, false, 85));
            foreach ($context['_seq'] as $context["key"] => $context["sample_char"]) {
                // line 86
                yield "\t\t\t\t\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input form=\"form\" type=\"radio\" name=\"vocation\" id=\"vocation";
                // line 88
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
                yield "\" value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                // line 89
                if (( !(null === ($context["vocation"] ?? null)) && (($context["vocation"] ?? null) == $context["key"]))) {
                    yield " checked=\"checked\"";
                }
                yield ">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label for=\"vocation";
                // line 90
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v0 = (($_v1 = ($context["config"] ?? null)) && is_array($_v1) || $_v1 instanceof ArrayAccess ? ($_v1["vocations"] ?? null) : null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[$context["key"]] ?? null) : null), "html", null, true);
                yield "</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['key'], $context['sample_char'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 94
            yield "\t\t\t\t\t\t\t\t\t\t\t</table>
\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t</table>
\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t";
        }
        // line 100
        yield "
\t\t\t\t\t\t\t";
        // line 101
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('hook')->getCallable()($context, "HOOK_ACCOUNT_CREATE_CHARACTER_BEFORE_TOWNS"), "html", null, true);
        yield "

\t\t\t\t\t\t\t";
        // line 103
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "character_towns", [], "any", false, false, false, 103)) > 1)) {
            // line 104
            yield "\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t<table class=\"TableContent\" width=\"100%\">
\t\t\t\t\t\t\t\t\t<tr class=\"Odd\" valign=\"top\">
\t\t\t\t\t\t\t\t\t\t<td width=\"160\"><br/><b>Select your city:</b></td>
\t\t\t\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t\t\t\t<table class=\"TableContent\" width=\"100%\">
\t\t\t\t\t\t\t\t\t\t\t\t";
            // line 110
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "character_towns", [], "any", false, false, false, 110));
            foreach ($context['_seq'] as $context["_key"] => $context["town_id"]) {
                // line 111
                yield "\t\t\t\t\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input form=\"form\" type=\"radio\" name=\"town\" id=\"town";
                // line 113
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["town_id"], "html", null, true);
                yield "\" value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["town_id"], "html", null, true);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                // line 114
                if (( !(null === ($context["town"] ?? null)) && (($context["town"] ?? null) == $context["town_id"]))) {
                    yield " checked=\"checked\"";
                }
                yield ">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label for=\"town";
                // line 115
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["town_id"], "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v2 = CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "towns", [], "any", false, false, false, 115)) && is_array($_v2) || $_v2 instanceof ArrayAccess ? ($_v2[$context["town_id"]] ?? null) : null), "html", null, true);
                yield "</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['town_id'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 119
            yield "\t\t\t\t\t\t\t\t\t\t\t</table>
\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t</table>
\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t";
        }
        // line 125
        yield "
\t\t\t\t\t\t\t";
        // line 126
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('hook')->getCallable()($context, "HOOK_ACCOUNT_CREATE_CHARACTER_AFTER_TOWNS"), "html", null, true);
        yield "

\t\t\t\t\t\t</tr>
\t\t\t\t\t</table>
\t\t\t\t</div>

\t\t\t\t";
        // line 132
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('hook')->getCallable()($context, "HOOK_ACCOUNT_CREATE_CHARACTER_AFTER_SECOND_TABLE"), "html", null, true);
        yield "

\t\t\t</td>
\t\t</tr>
\t</table>
</div>
<br/>
<table style=\"width:100%;\">
\t<tr align=\"center\">
\t\t<td>
\t\t\t<table border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
\t\t\t\t<tr>
\t\t\t\t\t<td style=\"border:0px;\">
\t\t\t\t\t\t<form id=\"form\" action=\"";
        // line 145
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/characters/create"), "html", null, true);
        yield "\" method=\"post\">
\t\t\t\t\t\t\t";
        // line 146
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('csrf')->getCallable()(), "html", null, true);
        yield "
\t\t\t\t\t\t\t<input type=\"hidden\" name=\"save\" value=\"1\">
\t\t\t\t\t\t\t";
        // line 148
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
\t\t\t\t\t<td style=\"border:0px;\">
\t\t\t\t\t\t<form action=\"";
        // line 158
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/manage"), "html", null, true);
        yield "\" method=\"post\">
\t\t\t\t\t\t\t";
        // line 159
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('csrf')->getCallable()(), "html", null, true);
        yield "
\t\t\t\t\t\t\t";
        // line 160
        yield Twig\Extension\CoreExtension::include($this->env, $context, "buttons.back.html.twig");
        yield "
\t\t\t\t\t\t</form>
\t\t\t\t\t</td>
\t\t\t\t</tr>
\t\t\t</table>
\t\t</td>
\t</tr>
</table>
<script type=\"text/javascript\" src=\"tools/check_name.js\"></script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "account.characters.create.html.twig";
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
        return array (  381 => 160,  377 => 159,  373 => 158,  360 => 148,  355 => 146,  351 => 145,  335 => 132,  326 => 126,  323 => 125,  315 => 119,  303 => 115,  297 => 114,  291 => 113,  287 => 111,  283 => 110,  275 => 104,  273 => 103,  268 => 101,  265 => 100,  257 => 94,  245 => 90,  239 => 89,  233 => 88,  229 => 86,  225 => 85,  217 => 79,  215 => 78,  207 => 73,  195 => 63,  184 => 61,  175 => 60,  172 => 59,  167 => 58,  165 => 57,  156 => 53,  148 => 50,  140 => 49,  124 => 36,  119 => 34,  109 => 27,  100 => 21,  96 => 20,  92 => 19,  88 => 18,  83 => 16,  79 => 15,  75 => 14,  71 => 13,  64 => 8,  60 => 6,  58 => 5,  54 => 4,  51 => 3,  47 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "account.characters.create.html.twig", "C:\\xampp\\htdocs\\myaac-1.8.9\\system\\templates\\account.characters.create.html.twig");
    }
}
