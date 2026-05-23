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

/* admin.settings.html.twig */
class __TwigTemplate_c807e410563510fd1587ca531fa0712b extends Template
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
        yield "<div class=\"card card-primary card-outline card-outline-tabs\">
\t<div class=\"card-header\">
\t\t<h5 class=\"m-0\">Settings</h5>
\t</div>
\t<div class=\"card-body\">
\t\t<form id=\"settings\" method=\"post\">
\t\t\t<div class=\"row\">
\t\t\t\t<div class=\"col-md-12\">
\t\t\t\t\t<div class=\"box\">
\t\t\t\t\t\t<div class=\"box-body\">
\t\t\t\t\t\t\t<button name=\"save\" type=\"submit\" class=\"btn btn-primary\">Save</button>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<br/>
\t\t\t\t\t\t";
        // line 14
        yield ($context["settingsParsed"] ?? null);
        yield "
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</form>
\t</div>
</div>
<style>
\t.setting-default {
\t\twhite-space: pre-wrap;
\t}
</style>
<script>
\tfunction doShowHide(el, show)
\t{
\t\tif (show) {
\t\t\t\$(el).show()
\t\t}
\t\telse {
\t\t\t\$(el).hide()
\t\t}
\t}

";
        // line 37
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["settings"] ?? null));
        foreach ($context['_seq'] as $context["key"] => $context["value"]) {
            // line 38
            yield "\t";
            if (CoreExtension::getAttribute($this->env, $this->source, $context["value"], "show_if", [], "any", true, true, false, 38)) {
                // line 39
                yield "\t\t\$(function () {
\t\t\t";
                // line 40
                $context["inputType"] = "input";
                // line 41
                yield "
\t\t\t";
                // line 42
                if (((($_v0 = (($_v1 = ($context["settings"] ?? null)) && is_array($_v1) || $_v1 instanceof ArrayAccess ? ($_v1[(($_v2 = CoreExtension::getAttribute($this->env, $this->source, $context["value"], "show_if", [], "any", false, false, false, 42)) && is_array($_v2) || $_v2 instanceof ArrayAccess ? ($_v2[0] ?? null) : null)] ?? null) : null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0["type"] ?? null) : null) == "options")) {
                    // line 43
                    yield "\t\t\t\t";
                    $context["inputType"] = "select";
                    // line 44
                    yield "\t\t\t";
                }
                // line 45
                yield "
\t\t\t\$('";
                // line 46
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["inputType"] ?? null), "html", null, true);
                yield "[name=\"settings[";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v3 = CoreExtension::getAttribute($this->env, $this->source, $context["value"], "show_if", [], "any", false, false, false, 46)) && is_array($_v3) || $_v3 instanceof ArrayAccess ? ($_v3[0] ?? null) : null), "html", null, true);
                yield "]\"]').change(function () {
\t\t\t\tperformChecks_";
                // line 47
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
                yield "(this);
\t\t\t});

\t\t\t";
                // line 50
                if (((($_v4 = (($_v5 = ($context["settings"] ?? null)) && is_array($_v5) || $_v5 instanceof ArrayAccess ? ($_v5[(($_v6 = CoreExtension::getAttribute($this->env, $this->source, $context["value"], "show_if", [], "any", false, false, false, 50)) && is_array($_v6) || $_v6 instanceof ArrayAccess ? ($_v6[0] ?? null) : null)] ?? null) : null)) && is_array($_v4) || $_v4 instanceof ArrayAccess ? ($_v4["type"] ?? null) : null) == "boolean")) {
                    // line 51
                    yield "\t\t\tperformChecks_";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
                    yield "('input[name=\"settings[";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v7 = CoreExtension::getAttribute($this->env, $this->source, $context["value"], "show_if", [], "any", false, false, false, 51)) && is_array($_v7) || $_v7 instanceof ArrayAccess ? ($_v7[0] ?? null) : null), "html", null, true);
                    yield "]\"]:checked');
\t\t\t";
                } else {
                    // line 53
                    yield "\t\t\tperformChecks_";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
                    yield "('";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["inputType"] ?? null), "html", null, true);
                    yield "[name=\"settings[";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v8 = CoreExtension::getAttribute($this->env, $this->source, $context["value"], "show_if", [], "any", false, false, false, 53)) && is_array($_v8) || $_v8 instanceof ArrayAccess ? ($_v8[0] ?? null) : null), "html", null, true);
                    yield "]\"]');
\t\t\t";
                }
                // line 55
                yield "\t\t});

\t\tfunction performChecks_";
                // line 57
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
                yield "(el)
\t\t{
\t\t\tlet success = false;

\t\t\tlet thisVal = \$(el).val();
\t\t\t";
                // line 62
                if (((($_v9 = (($_v10 = ($context["settings"] ?? null)) && is_array($_v10) || $_v10 instanceof ArrayAccess ? ($_v10[(($_v11 = CoreExtension::getAttribute($this->env, $this->source, $context["value"], "show_if", [], "any", false, false, false, 62)) && is_array($_v11) || $_v11 instanceof ArrayAccess ? ($_v11[0] ?? null) : null)] ?? null) : null)) && is_array($_v9) || $_v9 instanceof ArrayAccess ? ($_v9["type"] ?? null) : null) == "options")) {
                    // line 63
                    yield "\t\t\tthisVal = \$(el).find(\":selected\").val();
\t\t\t";
                }
                // line 65
                yield "
\t\t\tlet operator = '";
                // line 66
                yield (($_v12 = CoreExtension::getAttribute($this->env, $this->source, $context["value"], "show_if", [], "any", false, false, false, 66)) && is_array($_v12) || $_v12 instanceof ArrayAccess ? ($_v12[1] ?? null) : null);
                yield "';
\t\t\tif (operator === '>') {
\t\t\t\tsuccess = thisVal > Number('";
                // line 68
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v13 = CoreExtension::getAttribute($this->env, $this->source, $context["value"], "show_if", [], "any", false, false, false, 68)) && is_array($_v13) || $_v13 instanceof ArrayAccess ? ($_v13[2] ?? null) : null), "html", null, true);
                yield "');
\t\t\t}
\t\t\telse if (operator === '<') {
\t\t\t\tsuccess = thisVal < Number('";
                // line 71
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v14 = CoreExtension::getAttribute($this->env, $this->source, $context["value"], "show_if", [], "any", false, false, false, 71)) && is_array($_v14) || $_v14 instanceof ArrayAccess ? ($_v14[2] ?? null) : null), "html", null, true);
                yield "');
\t\t\t}
\t\t\telse if (operator === '==' || operator === '=') {
\t\t\t\tsuccess = thisVal == '";
                // line 74
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v15 = CoreExtension::getAttribute($this->env, $this->source, $context["value"], "show_if", [], "any", false, false, false, 74)) && is_array($_v15) || $_v15 instanceof ArrayAccess ? ($_v15[2] ?? null) : null), "html", null, true);
                yield "';
\t\t\t}

\t\t\tdoShowHide('#row_";
                // line 77
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
                yield "', success);
\t\t}
\t";
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['key'], $context['value'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 81
        yield "</script>
";
        // line 82
        yield ($context["script"] ?? null);
        yield "
<!-- jQuery Form Submit No Refresh + Toastify -->
<link rel=\"stylesheet\" type=\"text/css\" href=\"";
        // line 84
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("BASE_URL"), "html", null, true);
        yield "tools/css/toastify.min.css\">
<script type=\"text/javascript\" src=\"";
        // line 85
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("BASE_URL"), "html", null, true);
        yield "tools/js/toastify.min.js\"></script>
<script>
\t\$.ajaxSetup({
\t\theaders: {
\t\t\t'X-CSRF-TOKEN': \$('meta[name=\"csrf-token\"]').attr('content')
\t\t}
\t});

\tconst noChangesText = \"No changes has been made\";

\t\$('form')
\t\t.each(function(){
\t\t\t\$(this).data('serialized', \$(this).serialize())
\t\t})
\t\t.on('change input', function(){
\t\t\tconst disable = \$(this).serialize() === \$(this).data('serialized');
\t\t\t\$(this)
\t\t\t\t.find('input:submit, button:submit')
\t\t\t\t.prop('disabled', disable)
\t\t\t\t.prop('title', disable ? noChangesText : '')
\t\t\t;
\t\t})
\t\t.find('input:submit, button:submit')
\t\t.prop('disabled', true)
\t\t.prop('title', noChangesText)
\t;

\t\$('#settings').on('submit', function(e) {
\t\te.preventDefault();

\t\t\$.ajax({
\t\t\ttype: 'POST',
\t\t\turl: '";
        // line 117
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("ADMIN_URL"), "html", null, true);
        yield "tools/settings_save.php?plugin=";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["settingsKeyName"] ?? null), "html", null, true);
        yield "',
\t\t\tdata : \$(this).serialize(),
\t\t\tsuccess : function(response) {
\t\t\t\tToastify({
\t\t\t\t\tposition: 'center',
\t\t\t\t\ttext: response,
\t\t\t\t\tduration: 3000,
\t\t\t\t\tescapeMarkup: false,
\t\t\t\t}).showToast();

\t\t\t\tlet \$settings = \$('#settings');
\t\t\t\t\$settings.data('serialized', \$settings.serialize());
\t\t\t\t\$settings
\t\t\t\t\t.find('input:submit, button:submit')
\t\t\t\t\t.prop('disabled', true)
\t\t\t\t\t.prop('title', noChangesText);
\t\t\t},
\t\t\terror : function(response) {
\t\t\t\tToastify({
\t\t\t\t\tposition: 'center',
\t\t\t\t\ttext: response.responseText,
\t\t\t\t\tduration: 3000,
\t\t\t\t\tstyle: {
\t\t\t\t\t\tbackground: 'red',
\t\t\t\t\t},
\t\t\t\t\tescapeMarkup: false,
\t\t\t\t}).showToast();
\t\t\t}
\t\t});
\t});
</script>

<script>
";
        // line 150
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["settings"] ?? null));
        foreach ($context['_seq'] as $context["key"] => $context["value"]) {
            // line 151
            yield "\t";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["value"], "type", [], "any", false, false, false, 151) == "password")) {
                // line 152
                yield "\t\t\t\$(function () {
\t\t\t\t\$('#show-hide-";
                // line 153
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
                yield " a').on('click', function(event) {
\t\t\t\t\tevent.preventDefault();

\t\t\t\t\tconst \$showHideIcon = \$('#show-hide-";
                // line 156
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
                yield " i');
\t\t\t\t\tconst \$showHideInput = \$('#show-hide-";
                // line 157
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
                yield " input');
\t\t\t\t\tif(\$showHideInput.attr('type') === 'text'){
\t\t\t\t\t\t\$showHideInput.attr('type', 'password');
\t\t\t\t\t\t\$showHideIcon.addClass('fa-eye-slash');
\t\t\t\t\t\t\$showHideIcon.removeClass('fa-eye');
\t\t\t\t\t}else if(\$showHideInput.attr(\"type\") === 'password'){
\t\t\t\t\t\t\$showHideInput.attr('type', 'text');
\t\t\t\t\t\t\$showHideIcon.removeClass('fa-eye-slash');
\t\t\t\t\t\t\$showHideIcon.addClass('fa-eye');
\t\t\t\t\t}
\t\t\t\t});
\t\t\t});
\t";
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['key'], $context['value'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 171
        yield "</script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin.settings.html.twig";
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
        return array (  320 => 171,  300 => 157,  296 => 156,  290 => 153,  287 => 152,  284 => 151,  280 => 150,  242 => 117,  207 => 85,  203 => 84,  198 => 82,  195 => 81,  185 => 77,  179 => 74,  173 => 71,  167 => 68,  162 => 66,  159 => 65,  155 => 63,  153 => 62,  145 => 57,  141 => 55,  131 => 53,  123 => 51,  121 => 50,  115 => 47,  109 => 46,  106 => 45,  103 => 44,  100 => 43,  98 => 42,  95 => 41,  93 => 40,  90 => 39,  87 => 38,  83 => 37,  57 => 14,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin.settings.html.twig", "C:\\xampp\\htdocs\\myaac-1.8.9\\system\\templates\\admin.settings.html.twig");
    }
}
