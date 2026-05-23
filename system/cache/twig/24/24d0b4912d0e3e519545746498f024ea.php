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

/* account.management.html.twig */
class __TwigTemplate_e5a6897d20f6c581cfbea0e74fab053a extends Template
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
        yield "<style type=\"text/css\">
\t#account-manage {
\t\twidth: 100%;
\t\tmargin: auto;
\t\tpadding: 10px;
\t}
\tdiv#one {
\t\twidth: 150px;
\t\tfloat: left;
\t}
\tdiv#two {
\t\tmargin-left: 150px;
\t\tpadding-left: 10px;
\t}

\t.vertical-menu a {
\t\tbackground-color: ";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "lightborder", [], "any", false, false, false, 17), "html", null, true);
        yield "; /* Grey background color */
\t\tcolor: black; /* Black text color */
\t\tdisplay: block; /* Make the links appear below each other */
\t\tpadding: 12px; /* Add some padding */
\t\ttext-decoration: none; /* Remove underline from links */
\t}

\t.vertical-menu a:hover {
\t\tbackground-color: ";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "darkborder", [], "any", false, false, false, 25), "html", null, true);
        yield "; /* Dark grey background on mouse-over */
\t}
</style>
";
        // line 28
        $context["menus"] = ["Create Character" => "account/characters/create", "Delete Character" => "account/characters/delete", "Change Info" => "account/change-info", "Change Password" => "account/change-password", "Change Email" => "account/change-email"];
        // line 32
        yield "<div id=\"account-manage\">
\t<div id=\"one\">
\t\t<div class=\"vertical-menu\">
\t\t\t<a href=\"";
        // line 35
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/manage"), "html", null, true);
        yield "\">My Account</a>
\t\t\t";
        // line 36
        if (Twig\Extension\CoreExtension::testEmpty(($context["recovery_key"] ?? null))) {
            // line 37
            yield "\t\t\t\t<a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/register"), "html", null, true);
            yield "\">Register Account</a>
\t\t\t";
        }
        // line 39
        yield "\t\t\t";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["menus"] ?? null));
        foreach ($context['_seq'] as $context["name"] => $context["link"]) {
            // line 40
            yield "\t\t\t\t<a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()($context["link"]), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["name"], "html", null, true);
            yield "</a>
\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['name'], $context['link'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 42
        yield "\t\t\t";
        if ($this->env->getFunction('setting')->getCallable()("core.account_change_character_name")) {
            // line 43
            yield "\t\t\t\t<a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/characters/change-name"), "html", null, true);
            yield "\">Change Name</a>
\t\t\t";
        }
        // line 45
        yield "\t\t\t";
        if ($this->env->getFunction('setting')->getCallable()("core.account_change_character_sex")) {
            // line 46
            yield "\t\t\t\t<a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/characters/change-sex"), "html", null, true);
            yield "\">Change Sex</a>
\t\t\t";
        }
        // line 48
        yield "\t\t\t<a href=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/logout"), "html", null, true);
        yield "\">Logout</a>
\t\t</div>
\t</div>
\t<div id=\"two\">
\t\t<h1>My account</h1>
\t\t<p>Welcome to your account page, ";
        // line 53
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["account"] ?? null), "html", null, true);
        yield "<br>
\t\t\t";
        // line 54
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "lua", [], "any", false, false, false, 54), "freePremium", [], "any", false, false, false, 54)) {
            // line 55
            yield "\t\t\tYou have unlimited Premium Account.
\t\t\t";
        } else {
            // line 57
            yield "\t\t\t\t";
            $context["premiumDays"] = CoreExtension::getAttribute($this->env, $this->source, ($context["account_logged"] ?? null), "getPremDays", [], "method", false, false, false, 57);
            // line 58
            yield "\t\t\t\t";
            if ((($context["premiumDays"] ?? null) == 0)) {
                // line 59
                yield "\t\t\t\tYou don't have Premium Account
\t\t\t\t";
            } else {
                // line 61
                yield "\t\t\t\tYou have ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["premiumDays"] ?? null), "html", null, true);
                yield " days remaining Premium Account.
\t\t\t\t";
            }
            // line 63
            yield "\t\t\t";
        }
        // line 64
        yield "\t\t</p>

\t\t";
        // line 67
        yield "\t\t";
        if (Twig\Extension\CoreExtension::testEmpty(($context["recovery_key"] ?? null))) {
            // line 68
            yield "\t\t<div style=\"text-align:center\">
\t\t\tYou can register your account for increased protection. Click on \"Register Account\" and get your free recovery key today!<br/>
\t\t\t<form action=\"";
            // line 70
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/register"), "html", null, true);
            yield "\" method=\"post\">
\t\t\t\t";
            // line 71
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('csrf')->getCallable()(), "html", null, true);
            yield "
\t\t\t\t";
            // line 72
            $context["button_name"] = "Register Account";
            // line 73
            yield "\t\t\t\t";
            yield from $this->loadTemplate("buttons.base.html.twig", "account.management.html.twig", 73)->unwrap()->yield($context);
            // line 74
            yield "\t\t\t</form>
\t\t</div>
\t\t<br/>
\t\t";
        }
        // line 78
        yield "
\t\t";
        // line 79
        if (($context["email_request"] ?? null)) {
            // line 80
            yield "\t\t\t<div style=\"text-align:center\">
\t\t\t\tA request has been submitted to change the email address of this account to <b>";
            // line 81
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["email_new"] ?? null), "html", null, true);
            yield "</b>. After <b>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(($context["email_new_time"] ?? null), "j F Y, G:i:s"), "html", null, true);
            yield "</b> you can accept the new email address and finish the process. Please cancel the request if you do not want your email address to be changed! Also cancel the request if you have no access to the new email address!

\t\t\t\t<form action=\"";
            // line 83
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/change-email"), "html", null, true);
            yield "\" method=\"post\">
\t\t\t\t\t";
            // line 84
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('csrf')->getCallable()(), "html", null, true);
            yield "
\t\t\t\t\t";
            // line 85
            $context["button_name"] = "Edit";
            // line 86
            yield "\t\t\t\t\t";
            yield from $this->loadTemplate("buttons.base.html.twig", "account.management.html.twig", 86)->unwrap()->yield($context);
            // line 87
            yield "\t\t\t\t</form>
\t\t\t</div>
\t\t<br/><br/>
\t\t";
        }
        // line 91
        yield "\t\t";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('hook')->getCallable()($context, "HOOK_ACCOUNT_MANAGE_BEFORE_GENERAL_INFORMATION"), "html", null, true);
        yield "
\t\t<a name=\"General+Information\"></a>
\t\t<h2>General Information</h2>
\t\t<table width=\"100%\">
\t\t\t";
        // line 95
        if (( !CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "account_login_by_email", [], "any", false, false, false, 95) || CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "account_login_by_email_fallback", [], "any", false, false, false, 95))) {
            // line 96
            yield "\t\t\t<tr style=\"background-color: ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "lightborder", [], "any", false, false, false, 96), "html", null, true);
            yield ";\" >
\t\t\t\t<td style=\"width: 90px;\">Account ";
            // line 97
            if (Twig\Extension\CoreExtension::constant("USE_ACCOUNT_NAME")) {
                yield "Name";
            } else {
                yield "Number";
            }
            yield ":</td>
\t\t\t\t<td>";
            // line 98
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["account"] ?? null), "html", null, true);
            yield "</td>
\t\t\t</tr>
\t\t\t";
        }
        // line 101
        yield "\t\t\t<tr style=\"background-color: ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "darkborder", [], "any", false, false, false, 101), "html", null, true);
        yield ";\" >
\t\t\t\t<td style=\"width: 90px;\">Email Address:</td>
\t\t\t\t<td>";
        // line 103
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["account_email"] ?? null), "html", null, true);
        yield ($context["email_change"] ?? null);
        yield "
\t\t\t\t\t<form action=\"";
        // line 104
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/change-email"), "html", null, true);
        yield "\" method=\"post\">
\t\t\t\t\t\t";
        // line 105
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('csrf')->getCallable()(), "html", null, true);
        yield "
\t\t\t\t\t\t";
        // line 106
        $context["button_name"] = "Change Email";
        // line 107
        yield "\t\t\t\t\t\t";
        yield from $this->loadTemplate("buttons.base.html.twig", "account.management.html.twig", 107)->unwrap()->yield($context);
        // line 108
        yield "\t\t\t\t\t</form>
\t\t\t\t</td>
\t\t\t</tr>
\t\t\t<tr style=\"background-color: ";
        // line 111
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "lightborder", [], "any", false, false, false, 111), "html", null, true);
        yield ";\" >
\t\t\t\t<td>Created:</td>
\t\t\t\t<td>";
        // line 113
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(($context["account_created"] ?? null), "j F Y, G:i:s"), "html", null, true);
        yield "</td>
\t\t\t</tr>
\t\t\t<tr style=\"background-color: ";
        // line 115
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "darkborder", [], "any", false, false, false, 115), "html", null, true);
        yield ";\" >
\t\t\t\t<td>Last Login:</td>
\t\t\t\t<td>";
        // line 117
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["account_logged"] ?? null), "getCustomField", ["web_lastlogin"], "method", false, false, false, 117), "j F Y, G:i:s"), "html", null, true);
        yield "</td>
\t\t\t</tr>
\t\t\t";
        // line 120
        yield "\t\t\t<tr style=\"background-color: ";
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "lightborder", [], "any", false, false, false, 120);
        yield ";\" >
\t\t\t\t<td>Account Status:</td>
\t\t\t\t<td>";
        // line 122
        yield ($context["account_status"] ?? null);
        yield "</td>
\t\t\t</tr>
\t\t\t<tr style=\"background-color: ";
        // line 124
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "darkborder", [], "any", false, false, false, 124);
        yield ";\" >
\t\t\t\t<td>Registered:</td>
\t\t\t\t<td>";
        // line 126
        yield ($context["account_registered"] ?? null);
        yield "</td>
\t\t\t</tr>
\t\t\t";
        // line 129
        yield "\t\t</table>
\t\t<br/>
\t\t";
        // line 131
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('hook')->getCallable()($context, "HOOK_ACCOUNT_MANAGE_BEFORE_PUBLIC_INFORMATION"), "html", null, true);
        yield "
\t\t<a name=\"Public+Information\"></a>
\t\t<h2>Public Information</h2>
\t\t<table width=\"100%\">
\t\t\t<tr style=\"background-color: ";
        // line 135
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "lightborder", [], "any", false, false, false, 135), "html", null, true);
        yield ";\" >
\t\t\t\t<td style=\"width: 80px;\">Real name:</td>
\t\t\t\t<td>";
        // line 137
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["account_rlname"] ?? null), "html", null, true);
        yield "</td>
\t\t\t</tr>
\t\t\t<tr style=\"background-color: ";
        // line 139
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "darkborder", [], "any", false, false, false, 139), "html", null, true);
        yield ";\" >
\t\t\t\t<td style=\"width: 80px;\">Location:</td>
\t\t\t\t<td >";
        // line 141
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["account_location"] ?? null), "html", null, true);
        yield "</td>
\t\t\t</tr>
\t\t</table>
\t\t<form action=\"";
        // line 144
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/change-info"), "html", null, true);
        yield "\" method=\"post\">
\t\t\t";
        // line 145
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('csrf')->getCallable()(), "html", null, true);
        yield "
\t\t\t";
        // line 146
        $context["button_name"] = "Change Info";
        // line 147
        yield "\t\t\t";
        yield from $this->loadTemplate("buttons.base.html.twig", "account.management.html.twig", 147)->unwrap()->yield($context);
        // line 148
        yield "\t\t</form>
\t\t<br/>
\t\t";
        // line 150
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('hook')->getCallable()($context, "HOOK_ACCOUNT_MANAGE_BEFORE_ACCOUNT_LOGS"), "html", null, true);
        yield "
\t\t<a name=\"Account+Logs\" ></a>
\t\t<h2>Account Logs</h2>
\t\t<table>
\t\t\t<tr bgcolor=\"";
        // line 154
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "vdarkborder", [], "any", false, false, false, 154), "html", null, true);
        yield "\" class=\"white\">
\t\t\t\t<th>Action</th><th>Date</th><th>IP</th>
\t\t\t</tr>
\t\t\t";
        // line 158
        yield "\t\t\t\t";
        $context["i"] = 0;
        // line 159
        yield "\t\t\t\t";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["actions"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["action"]) {
            // line 160
            yield "\t\t\t\t\t";
            $context["i"] = (($context["i"] ?? null) + 1);
            // line 161
            yield "\t\t\t\t\t<tr style=\"background-color: ";
            yield $this->env->getFunction('getStyle')->getCallable()(($context["i"] ?? null));
            yield "\">
\t\t\t\t\t\t<td>";
            // line 162
            yield CoreExtension::getAttribute($this->env, $this->source, $context["action"], "action", [], "any", false, false, false, 162);
            yield "</td>
\t\t\t\t\t\t<td>";
            // line 163
            yield $this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["action"], "date", [], "any", false, false, false, 163), "jS F Y H:i:s");
            yield "</td>
\t\t\t\t\t\t<td>";
            // line 164
            yield CoreExtension::getAttribute($this->env, $this->source, $context["action"], "ip", [], "any", false, false, false, 164);
            yield "</td>
\t\t\t\t\t</tr>
\t\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['action'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 167
        yield "\t\t\t";
        // line 168
        yield "\t\t</table>
\t\t<br/>
\t\t";
        // line 170
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('hook')->getCallable()($context, "HOOK_ACCOUNT_MANAGE_BEFORE_CHARACTERS"), "html", null, true);
        yield "
\t\t<a name=\"Characters\" ></a>
\t\t<h2>Character list: ";
        // line 172
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["players"] ?? null)), "html", null, true);
        yield " characters.</h2>
\t\t<table>
\t\t\t<tr bgcolor=\"";
        // line 174
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "vdarkborder", [], "any", false, false, false, 174), "html", null, true);
        yield "\" class=\"white\">
\t\t\t\t<th>Name</th><th>Level</th><th>Vocation</th><th>Town</th><th>Last login</th><th>Status</th><th>Hide</th><th>Edit</th>
\t\t\t</tr>
\t\t\t";
        // line 177
        $context["i"] = 0;
        // line 178
        yield "\t\t\t";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["players"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["player"]) {
            // line 179
            yield "\t\t\t\t";
            $context["i"] = (($context["i"] ?? null) + 1);
            // line 180
            yield "\t\t\t\t<tr bgcolor=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getStyle')->getCallable()(($context["i"] ?? null)), "html", null, true);
            yield "\">
\t\t\t\t\t<td>
\t\t\t\t\t\t<a href=\"";
            // line 182
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()(("characters/" . $this->env->getFilter('urlencode')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["player"], "getName", [], "method", false, false, false, 182)))), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["player"], "getName", [], "method", false, false, false, 182), "html", null, true);
            yield "</a>";
            if (CoreExtension::getAttribute($this->env, $this->source, $context["player"], "isDeleted", [], "method", false, false, false, 182)) {
                yield "<span style=\"color: red\"><b> [ DELETED ] </b></span>";
            }
            // line 183
            yield "\t\t\t\t\t</td>
\t\t\t\t\t<td>";
            // line 184
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["player"], "getLevel", [], "method", false, false, false, 184), "html", null, true);
            yield "</td>
\t\t\t\t\t<td>";
            // line 185
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["player"], "getVocationName", [], "method", false, false, false, 185), "html", null, true);
            yield "</td>
\t\t\t\t\t<td>";
            // line 186
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v0 = CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "towns", [], "any", false, false, false, 186)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[CoreExtension::getAttribute($this->env, $this->source, $context["player"], "getTownId", [], "method", false, false, false, 186)] ?? null) : null), "html", null, true);
            yield "</td>
\t\t\t\t\t<td>";
            // line 187
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["player"], "getLastLogin", [], "method", false, false, false, 187) > 0)) {
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["player"], "getLastLogin", [], "any", false, false, false, 187), "d F Y (H:i)"), "html", null, true);
            } else {
                yield "Never.";
            }
            yield "</td>
\t\t\t\t\t<td>";
            // line 188
            if (CoreExtension::getAttribute($this->env, $this->source, $context["player"], "isOnline", [], "method", false, false, false, 188)) {
                yield "<span style=\"color: green\">ONLINE</span>";
            } else {
                yield "<span style=\"color: red\">Offline</span>";
            }
            yield "</td>
\t\t\t\t\t<td>";
            // line 189
            if (CoreExtension::getAttribute($this->env, $this->source, $context["player"], "isHidden", [], "method", false, false, false, 189)) {
                yield "Hidden";
            } else {
                yield "Visible";
            }
            yield "</td>
\t\t\t\t\t<td>";
            // line 190
            if ( !CoreExtension::getAttribute($this->env, $this->source, $context["player"], "isDeleted", [], "method", false, false, false, 190)) {
                yield "[<a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()(("account/characters/change-comment?name=" . $this->env->getFilter('urlencode')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["player"], "getName", [], "method", false, false, false, 190)))), "html", null, true);
                yield "\" >Edit</a>]";
            }
            yield "</td>
\t\t\t\t</tr>
\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['player'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 193
        yield "\t\t</table>
\t\t<br/>
\t\t<table>
\t\t\t<tr>
\t\t\t\t<td>
\t\t\t\t\t<form action=\"";
        // line 198
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/characters/create"), "html", null, true);
        yield "\" method=\"post\" >
\t\t\t\t\t\t";
        // line 199
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('csrf')->getCallable()(), "html", null, true);
        yield "
\t\t\t\t\t\t";
        // line 200
        $context["button_name"] = "Create Character";
        // line 201
        yield "\t\t\t\t\t\t";
        yield from $this->loadTemplate("buttons.base.html.twig", "account.management.html.twig", 201)->unwrap()->yield($context);
        // line 202
        yield "\t\t\t\t\t</form>
\t\t\t\t</td>
\t\t\t\t";
        // line 204
        if ($this->env->getFunction('setting')->getCallable()("core.account_change_character_name")) {
            // line 205
            yield "\t\t\t\t<td>
\t\t\t\t\t<form action=\"";
            // line 206
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/characters/change-name"), "html", null, true);
            yield "\" method=\"post\" >
\t\t\t\t\t\t";
            // line 207
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('csrf')->getCallable()(), "html", null, true);
            yield "
\t\t\t\t\t\t";
            // line 208
            $context["button_name"] = "Change Name";
            // line 209
            yield "\t\t\t\t\t\t";
            yield from $this->loadTemplate("buttons.base.html.twig", "account.management.html.twig", 209)->unwrap()->yield($context);
            // line 210
            yield "\t\t\t\t\t</form>
\t\t\t\t</td>
\t\t\t\t";
        }
        // line 213
        yield "\t\t\t\t";
        if ($this->env->getFunction('setting')->getCallable()("core.account_change_character_sex")) {
            // line 214
            yield "\t\t\t\t<td>
\t\t\t\t\t<form action=\"";
            // line 215
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/characters/change-sex"), "html", null, true);
            yield "\" method=\"post\" >
\t\t\t\t\t\t";
            // line 216
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('csrf')->getCallable()(), "html", null, true);
            yield "
\t\t\t\t\t\t";
            // line 217
            $context["button_name"] = "Change Sex";
            // line 218
            yield "\t\t\t\t\t\t";
            yield from $this->loadTemplate("buttons.base.html.twig", "account.management.html.twig", 218)->unwrap()->yield($context);
            // line 219
            yield "\t\t\t\t\t</form>
\t\t\t\t</td>
\t\t\t\t";
        }
        // line 222
        yield "\t\t\t\t<td>
\t\t\t\t\t<form action=\"";
        // line 223
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('getLink')->getCallable()("account/characters/delete"), "html", null, true);
        yield "\" method=\"post\">
\t\t\t\t\t\t";
        // line 224
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('csrf')->getCallable()(), "html", null, true);
        yield "
\t\t\t\t\t\t";
        // line 225
        $context["button_name"] = "Delete Character";
        // line 226
        yield "\t\t\t\t\t\t";
        yield from $this->loadTemplate("buttons.base.html.twig", "account.management.html.twig", 226)->unwrap()->yield($context);
        // line 227
        yield "\t\t\t\t\t</form>
\t\t\t\t</td>
\t\t\t</tr>
\t\t</table>
\t\t<br/>
\t\t";
        // line 232
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('hook')->getCallable()($context, "HOOK_ACCOUNT_MANAGE_AFTER_CHARACTERS"), "html", null, true);
        yield "
\t</div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "account.management.html.twig";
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
        return array (  618 => 232,  611 => 227,  608 => 226,  606 => 225,  602 => 224,  598 => 223,  595 => 222,  590 => 219,  587 => 218,  585 => 217,  581 => 216,  577 => 215,  574 => 214,  571 => 213,  566 => 210,  563 => 209,  561 => 208,  557 => 207,  553 => 206,  550 => 205,  548 => 204,  544 => 202,  541 => 201,  539 => 200,  535 => 199,  531 => 198,  524 => 193,  511 => 190,  503 => 189,  495 => 188,  487 => 187,  483 => 186,  479 => 185,  475 => 184,  472 => 183,  464 => 182,  458 => 180,  455 => 179,  450 => 178,  448 => 177,  442 => 174,  437 => 172,  432 => 170,  428 => 168,  426 => 167,  417 => 164,  413 => 163,  409 => 162,  404 => 161,  401 => 160,  396 => 159,  393 => 158,  387 => 154,  380 => 150,  376 => 148,  373 => 147,  371 => 146,  367 => 145,  363 => 144,  357 => 141,  352 => 139,  347 => 137,  342 => 135,  335 => 131,  331 => 129,  326 => 126,  321 => 124,  316 => 122,  310 => 120,  305 => 117,  300 => 115,  295 => 113,  290 => 111,  285 => 108,  282 => 107,  280 => 106,  276 => 105,  272 => 104,  267 => 103,  261 => 101,  255 => 98,  247 => 97,  242 => 96,  240 => 95,  232 => 91,  226 => 87,  223 => 86,  221 => 85,  217 => 84,  213 => 83,  206 => 81,  203 => 80,  201 => 79,  198 => 78,  192 => 74,  189 => 73,  187 => 72,  183 => 71,  179 => 70,  175 => 68,  172 => 67,  168 => 64,  165 => 63,  159 => 61,  155 => 59,  152 => 58,  149 => 57,  145 => 55,  143 => 54,  139 => 53,  130 => 48,  124 => 46,  121 => 45,  115 => 43,  112 => 42,  101 => 40,  96 => 39,  90 => 37,  88 => 36,  84 => 35,  79 => 32,  77 => 28,  71 => 25,  60 => 17,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "account.management.html.twig", "C:\\xampp\\htdocs\\myaac-1.8.9\\system\\templates\\account.management.html.twig");
    }
}
