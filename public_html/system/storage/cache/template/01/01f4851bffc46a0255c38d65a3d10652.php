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

/* extension/dashboard/domovyk_info.twig */
class __TwigTemplate_4b7a50108d0f76016ba292e195b6fd55 extends Template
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
        yield "<div id=\"domovyk\" class=\"panel panel-default\">
    <div class=\"panel-heading\">
        <h3 class=\"panel-title\"><i class=\"fa fa-calendar\"></i> ";
        // line 3
        yield ($context["heading_title"] ?? null);
        yield "</h3>
        <button type=\"button\" id=\"button-phpinfo\" title=\"";
        // line 4
        yield ($context["text_phpinfo"] ?? null);
        yield "\" class=\"btn btn-info\">phpinfo</button>
        ";
        // line 5
        if ((($tmp = ($context["phpversion"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 6
            yield "            <button type=\"button\" title=\"";
            yield ($context["text_copy"] ?? null);
            yield "\" onclick=\"copyToClipboard('#phpversion')\" class=\"btn\"><i
                    class=\"fa fa-php\"></i> <span id=\"phpversion\">PHP ";
            // line 7
            yield ($context["phpversion"] ?? null);
            yield "</span></button>";
        }
        // line 8
        yield "        ";
        if ((($tmp = ($context["database_version"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 9
            yield "            <button type=\"button\" title=\"";
            yield ($context["text_copy"] ?? null);
            yield "\"  onclick=\"copyToClipboard('#database_version')\" class=\"btn\"><i
                    class=\"fa fa-database\"></i> <span id=\"database_version\">";
            // line 10
            yield ($context["database_version"] ?? null);
            yield "</span>
            </button>";
        }
        // line 12
        yield "        ";
        if ((($tmp = ($context["ioncube_version"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 13
            yield "            <button type=\"button\" title=\"";
            yield ($context["text_copy"] ?? null);
            yield "\"   onclick=\"copyToClipboard('#ioncube_version')\" class=\"btn\"><i
                    class=\"fa fa-square\"></i> <span id=\"ioncube_version\">ionCube ";
            // line 14
            yield ($context["ioncube_version"] ?? null);
            yield "</span>
            </button>";
        }
        // line 16
        yield "        ";
        if ((($tmp = ($context["disk_free_space"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 17
            yield "            <button type=\"button\" title=\"";
            yield ($context["text_copy"] ?? null);
            yield "\"   onclick=\"copyToClipboard('#disk_free_space')\" class=\"btn";
            if ((($tmp = ($context["disk_free_space_warning"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield " btn-danger";
            }
            yield "\"><i
                    class=\"fa fa-hdd-o\"></i> <span
                    id=\"disk_free_space\">";
            // line 19
            yield ($context["text_disk_free_space"] ?? null);
            yield " ";
            yield CoreExtension::getAttribute($this->env, $this->source, ($context["disk_free_space"] ?? null), "size", [], "any", false, false, false, 19);
            yield CoreExtension::getAttribute($this->env, $this->source, ($context["disk_free_space"] ?? null), "unit", [], "any", false, false, false, 19);
            yield "</span>
            </button>";
        }
        // line 21
        yield "        <div class=\"pull-right\">
            <a title=\"";
        // line 22
        yield ($context["text_setting"] ?? null);
        yield "\" href=\"";
        yield ($context["setting"] ?? null);
        yield "\" class=\"close\"><i class=\"fa fa-cog fa-2x \"></i></a>
        </div>
    </div>
    <div class=\"alert-body\"></div>
    <ul class=\"list-group\">
        <li class=\"list-group-item\">
            <table class=\"table table-bordered\">
                <tr>
                    <td>
                        <button type=\"button\" value=\"theme\" data-toggle=\"tooltip\" title=\"";
        // line 31
        yield ($context["button_refresh"] ?? null);
        yield "\"
                                class=\"btn btn-warning\"><i class=\"fa fa-refresh\"></i></button>
                        <div class=\"btn-group\" data-toggle=\"buttons\">
                            ";
        // line 34
        if ((($tmp = ($context["developer_theme"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 35
            yield "                                <label class=\"btn btn-success active\" ";
            if ((($tmp =  !($context["eval"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "disabled=\"disabled\"";
            }
            yield ">
                                    <input type=\"radio\" name=\"developer_theme\" value=\"1\" autocomplete=\"off\"
                                           ";
            // line 37
            if ((($tmp =  !($context["eval"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "disabled=\"disabled\"";
            }
            yield " checked/>
                                    ";
            // line 38
            yield ($context["button_on"] ?? null);
            yield "
                                </label>
                            ";
        } else {
            // line 41
            yield "                                <label class=\"btn btn-success\" ";
            if ((($tmp =  !($context["eval"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "disabled=\"disabled\"";
            }
            yield ">
                                    <input type=\"radio\" name=\"developer_theme\" value=\"1\" autocomplete=\"off\"
                                           ";
            // line 43
            if ((($tmp =  !($context["eval"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "disabled=\"disabled\"";
            }
            yield "/>
                                    ";
            // line 44
            yield ($context["button_on"] ?? null);
            yield "
                                </label>
                            ";
        }
        // line 47
        yield "                            ";
        if ((($tmp =  !($context["developer_theme"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 48
            yield "                                <label class=\"btn btn-danger active\" ";
            if ((($tmp =  !($context["eval"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "disabled=\"disabled\"";
            }
            yield ">
                                    <input type=\"radio\" name=\"developer_theme\" value=\"0\" autocomplete=\"off\"
                                           ";
            // line 50
            if ((($tmp =  !($context["eval"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "disabled=\"disabled\"";
            }
            yield " checked/>
                                    ";
            // line 51
            yield ($context["button_off"] ?? null);
            yield "
                                </label>
                            ";
        } else {
            // line 54
            yield "                                <label class=\"btn btn-danger\" ";
            if ((($tmp =  !($context["eval"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "disabled=\"disabled\"";
            }
            yield ">
                                    <input type=\"radio\" name=\"developer_theme\" value=\"0\" autocomplete=\"off\"
                                           ";
            // line 56
            if ((($tmp =  !($context["eval"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "disabled=\"disabled\"";
            }
            yield "/>
                                    ";
            // line 57
            yield ($context["button_off"] ?? null);
            yield "
                                </label>
                            ";
        }
        // line 59
        yield "</div> ";
        yield ($context["entry_theme_cache"] ?? null);
        yield "
                    </td>
                    <td>
                        <button type=\"button\" value=\"sass\" data-toggle=\"tooltip\" title=\"";
        // line 62
        yield ($context["button_refresh"] ?? null);
        yield "\"
                                class=\"btn btn-warning\"><i class=\"fa fa-refresh\"></i></button>
                        <div class=\"btn-group\" data-toggle=\"buttons\">";
        // line 64
        if ((($tmp = ($context["developer_sass"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 65
            yield "                                <label class=\"btn btn-success active\">
                                    <input type=\"radio\" name=\"developer_sass\" value=\"1\" autocomplete=\"off\" checked>
                                    ";
            // line 67
            yield ($context["button_on"] ?? null);
            yield "</label>
                            ";
        } else {
            // line 69
            yield "                                <label class=\"btn btn-success\">
                                    <input type=\"radio\" name=\"developer_sass\" value=\"1\" autocomplete=\"off\">
                                    ";
            // line 71
            yield ($context["button_on"] ?? null);
            yield "</label>
                            ";
        }
        // line 73
        yield "                            ";
        if ((($tmp =  !($context["developer_sass"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 74
            yield "                                <label class=\"btn btn-danger active\">
                                    <input type=\"radio\" name=\"developer_sass\" value=\"0\" autocomplete=\"off\" checked>
                                    ";
            // line 76
            yield ($context["button_off"] ?? null);
            yield "</label>
                            ";
        } else {
            // line 78
            yield "                                <label class=\"btn btn-danger\">
                                    <input type=\"radio\" name=\"developer_sass\" value=\"0\" autocomplete=\"off\">
                                    ";
            // line 80
            yield ($context["button_off"] ?? null);
            yield "</label>
                            ";
        }
        // line 81
        yield "</div> ";
        yield ($context["entry_sass"] ?? null);
        yield "</td>
                    <td class=\"text-right\">";
        // line 82
        yield ($context["entry_modification_cache"] ?? null);
        yield " <a id=\"odmod-refresh\" data-toggle=\"tooltip\"
                                                                             title=\"";
        // line 83
        yield ($context["button_refresh"] ?? null);
        yield "\"
                                                                             class=\"btn btn-warning\"><i
                                    class=\"fa fa-refresh\"></i></a></td>
                    <td class=\"text-right\">";
        // line 86
        yield ($context["entry_allcache"] ?? null);
        yield "
                        <button type=\"button\" value=\"allcache\" data-toggle=\"tooltip\" title=\"";
        // line 87
        yield ($context["button_refresh"] ?? null);
        yield "\"
                                class=\"btn btn-warning\"><i class=\"fa fa-refresh\"></i></button>
                    </td>
                </tr>
            </table>
        </li>
        ";
        // line 93
        if ((($tmp = ($context["disk_free_space_warning"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 94
            yield "            <li class=\"list-group-item\">";
            yield ($context["disk_free_space_warning"] ?? null);
            yield "</li>
        ";
        }
        // line 96
        yield "        ";
        if ((($tmp =  !($context["developer_theme"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 97
            yield "            <li class=\"list-group-item\"><span class=\"btn-warning btn-xs\">";
            yield ($context["text_warning"] ?? null);
            yield "</span> ";
            yield ($context["text_twig_off_warning"] ?? null);
            yield "</li>
        ";
        }
        // line 99
        yield "        ";
        if ((($tmp = ($context["folders"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 100
            yield "            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["folders"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["folder"]) {
                // line 101
                yield "                <li class=\"list-group-item\">
                    <button type=\"button\" value=\"";
                // line 102
                yield CoreExtension::getAttribute($this->env, $this->source, $context["folder"], "key", [], "any", false, false, false, 102);
                yield "\" data-toggle=\"tooltip\" title=\"";
                yield ($context["text_clear"] ?? null);
                yield "\"
                            class=\"btn btn-warning clearFolder\" data-original-title=\"";
                // line 103
                yield ($context["button_refresh"] ?? null);
                yield "\"><i
                                class=\"fa fa-refresh\"></i></button>
                    <button type=\"button\" value=\"";
                // line 105
                yield CoreExtension::getAttribute($this->env, $this->source, $context["folder"], "key", [], "any", false, false, false, 105);
                yield "\" data-toggle=\"tooltip\" title=\"";
                yield ($context["text_calculate"] ?? null);
                yield "\"
                            class=\"btn btn-success calcFolder\" data-original-title=\"";
                // line 106
                yield ($context["button_refresh"] ?? null);
                yield "\"><i
                                class=\"fa fa-cogs\"></i></button>
                    ";
                // line 108
                yield CoreExtension::getAttribute($this->env, $this->source, $context["folder"], "name", [], "any", false, false, false, 108);
                yield "<span
                            class=\"textFolder\">";
                // line 109
                yield CoreExtension::getAttribute($this->env, $this->source, $context["folder"], "size", [], "any", false, false, false, 109);
                yield " ";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["folder"], "files", [], "any", false, false, false, 109);
                if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["folder"], "warning_size", [], "any", false, false, false, 109)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield ($context["text_normal"] ?? null);
                } else {
                    yield " ";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["folder"], "warning_size", [], "any", false, false, false, 109);
                    yield " ";
                }
                yield "</span>
                </li>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['folder'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 112
            yield "        ";
        }
        // line 113
        yield "
        <li class=\"list-group-item\">
            ";
        // line 115
        if ((($tmp = ($context["danger_funtions"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 116
            yield "                <span class=\"btn-warning btn-xs\">";
            yield ($context["text_warning"] ?? null);
            yield "</span> ";
            yield ($context["text_danger_info"] ?? null);
            yield "
                <span>";
            // line 117
            yield ($context["danger_funtions"] ?? null);
            yield "</span>
            ";
        } else {
            // line 119
            yield "                <span class=\"btn-warning btn-xs\">";
            yield ($context["text_normal"] ?? null);
            yield "</span> ";
            yield ($context["text_danger_info_normal"] ?? null);
            yield "
            ";
        }
        // line 121
        yield "        </li>
        <li class=\"list-group-item\">
            ";
        // line 123
        if ((($tmp = ($context["warning_funtions"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 124
            yield "                <span class=\"btn-warning btn-xs\">";
            yield ($context["text_warning"] ?? null);
            yield "</span> ";
            yield ($context["text_warning_info"] ?? null);
            yield "
                <span>";
            // line 125
            yield ($context["warning_funtions"] ?? null);
            yield "</span>
            ";
        } else {
            // line 127
            yield "                <span class=\"btn-warning btn-xs\">";
            yield ($context["text_normal"] ?? null);
            yield "</span> ";
            yield ($context["text_warning_info_normal"] ?? null);
            yield "
            ";
        }
        // line 129
        yield "        </li>
        ";
        // line 130
        if ((($tmp = ($context["activities"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 131
            yield "            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["activities"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["activity"]) {
                // line 132
                yield "                <li class=\"list-group-item\">";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "comment", [], "any", false, false, false, 132);
                yield "<br/>
                    <small class=\"text-muted\"><i class=\"fa fa-clock-o\"></i> ";
                // line 133
                yield CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "date_added", [], "any", false, false, false, 133);
                yield "</small></li>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['activity'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 135
            yield "        ";
        }
        // line 136
        yield "
    </ul>
</div>
<style>
    #domovyk .btn-group label {
        background: #a9a9a9
    }

    #domovyk .btn-group label.btn-success.active {
        background-color: #4cb64c;
    }

    #domovyk .btn-group label.btn-danger.active {
        background-color: #d0321e;
    }
</style>
<script type=\"text/javascript\"><!--
    \$('#button-phpinfo').on('click', function () {
        \$.ajax({
            url: 'index.php?route=extension/dashboard/domovyk/phpinfo&user_token=";
        // line 155
        yield ($context["user_token"] ?? null);
        yield "',
            dataType: 'html',
            beforeSend: function () {
                \$('#modal-phpinfo').button('loading');
            },
            complete: function () {
                \$('#modal-phpinfo').button('reset');
            },
            success: function (html) {
                \$('#modal-phpinfo').remove();

                \$('body').prepend('<div id=\"modal-phpinfo\" class=\"modal\">' + html + '</div>');

                \$('#modal-phpinfo').modal('show');
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
            }
        });
    });


    function setTooltip(element) {
        \$(element).tooltip('enable');
        \$(element).tooltip('hide')
            .attr('data-original-title', '";
        // line 180
        yield ($context["text_copied"] ?? null);
        yield "')
            .tooltip('show');
    }

    function hideTooltip(element) {
        setTimeout(function () {
            \$(element).tooltip('disable');
        }, 1000);
    }

    function copyToClipboard(element) {
        var \$temp = \$(\"<input>\");
        \$(\"body\").append(\$temp);
        \$temp.val(\$(element).text()).select();
        document.execCommand(\"copy\");
        setTooltip(element);
        hideTooltip(element);
        \$temp.remove();
    }

    function calcFolder(element) {

        \$.ajax({
            url: 'index.php?route=extension/dashboard/domovyk/calc&dir=' + \$(element).attr('value') + '&user_token=";
        // line 203
        yield ($context["user_token"] ?? null);
        yield "',
            dataType: 'json',
            beforeSend: function () {
                \$(element).button('loading');
            },
            complete: function () {
                \$(element).button('reset');
                \$(element).tooltip('disable');
            },
            success: function (json) {
                \$('.alert-dismissible').remove();

                if (json['error']) {
                    \$(element).parent().find('.textFolder').html(json['error']['warning']);
                }

                if (json['success']) {
                    \$(element).parent().find('.textFolder').html(json['success']);
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
            }
        });

    }

    \$('#domovyk button.clearFolder').on('click', function () {
        var element = this;

        \$.ajax({
            url: 'index.php?route=extension/dashboard/domovyk/clear&dir=' + \$(element).attr('value') + '&user_token=";
        // line 234
        yield ($context["user_token"] ?? null);
        yield "',
            dataType: 'json',
            beforeSend: function () {
                \$(element).button('loading');
            },
            complete: function () {
                \$(element).button('reset');
            },
            success: function (json) {
                \$('.alert-dismissible').remove();

                if (json['error']) {
                    \$(element).parent().prepend('<div class=\"alert alert-danger alert-dismissible\"><i class=\"fa fa-exclamation-circle\"></i> ' + json['error']['warning'] + ' <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button></div>');
                }

                if (json['success']) {
                    \$(element).parent().prepend('<div class=\"alert alert-success alert-dismissible\"><i class=\"fa fa-check-circle\"></i> ' + json['success'] + ' <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button></div>');
                    setTimeout(function () {
                        calcFolder(element);
                    }, 2000);
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
            }
        });
    });

    \$('#domovyk button.calcFolder').on('click', function () {
        var element = this;

        calcFolder(element);
    });
    //--></script>
<script type=\"text/javascript\"><!--
    \$('#domovyk input[name=\\'developer_theme\\'], input[name=\\'developer_sass\\']').on('change', function () {
        \$.ajax({
            url: 'index.php?route=common/developer/edit&user_token=";
        // line 271
        yield ($context["user_token"] ?? null);
        yield "',
            type: 'post',
            data: \$('input[name=\\'developer_theme\\']:checked, input[name=\\'developer_sass\\']:checked'),
            dataType: 'json',
            beforeSend: function () {
                \$('input[name=\\'developer_theme\\'], input[name=\\'developer_sass\\']').prop('disabled', true);
            },
            complete: function () {
                \$('input[name=\\'developer_theme\\'], input[name=\\'developer_sass\\']').prop('disabled', false);
            },
            success: function (json) {
                \$('.alert-dismissible').remove();

                if (json['error']) {
                    \$('#domovyk .alert-body').prepend('<div class=\"alert alert-danger alert-dismissible\"><i class=\"fa fa-exclamation-circle\"></i> ' + json['error']['warning'] + ' <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button></div>');
                }

                if (json['success']) {
                    \$('#domovyk .alert-body').prepend('<div class=\"alert alert-success alert-dismissible\"><i class=\"fa fa-check-circle\"></i> ' + json['success'] + ' <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button></div>');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
            }
        });
    });

    \$('#domovyk table button').on('click', function () {
        var element = this;

        \$.ajax({
            url: 'index.php?route=common/developer/' + \$(element).attr('value') + '&user_token=";
        // line 302
        yield ($context["user_token"] ?? null);
        yield "',
            dataType: 'json',
            beforeSend: function () {
                \$(element).button('loading');
            },
            complete: function () {
                \$(element).button('reset');
            },
            success: function (json) {
                \$('.alert-dismissible').remove();

                if (json['error']) {
                    \$('#domovyk .alert-body').prepend('<div class=\"alert alert-danger alert-dismissible\"><i class=\"fa fa-exclamation-circle\"></i> ' + json['error']['warning'] + ' <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button></div>');
                }

                if (json['success']) {
                    \$('#domovyk .alert-body').prepend('<div class=\"alert alert-success alert-dismissible\"><i class=\"fa fa-check-circle\"></i> ' + json['success'] + ' <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button></div>');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
            }
        });
    });

    \$('#odmod-refresh').on('click', function () {
        var element = this;

        \$.ajax({
            url: 'index.php?route=marketplace/modification/refresh&user_token=";
        // line 331
        yield ($context["user_token"] ?? null);
        yield "',
            dataType: 'json',
            complete: function () {
                \$(element).button('reset');
                \$('.alert-dismissible').remove();
                \$('#domovyk .alert-body').prepend('<div class=\"alert alert-success alert-dismissible\"><i class=\"fa fa-check-circle\"></i> ";
        // line 336
        yield ($context["text_ocmod_cache_success"] ?? null);
        yield " <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button></div>');
            }
        });
    });
    //--></script>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/dashboard/domovyk_info.twig";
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
        return array (  679 => 336,  671 => 331,  639 => 302,  605 => 271,  565 => 234,  531 => 203,  505 => 180,  477 => 155,  456 => 136,  453 => 135,  445 => 133,  440 => 132,  435 => 131,  433 => 130,  430 => 129,  422 => 127,  417 => 125,  410 => 124,  408 => 123,  404 => 121,  396 => 119,  391 => 117,  384 => 116,  382 => 115,  378 => 113,  375 => 112,  357 => 109,  353 => 108,  348 => 106,  342 => 105,  337 => 103,  331 => 102,  328 => 101,  323 => 100,  320 => 99,  312 => 97,  309 => 96,  303 => 94,  301 => 93,  292 => 87,  288 => 86,  282 => 83,  278 => 82,  273 => 81,  268 => 80,  264 => 78,  259 => 76,  255 => 74,  252 => 73,  247 => 71,  243 => 69,  238 => 67,  234 => 65,  232 => 64,  227 => 62,  220 => 59,  214 => 57,  208 => 56,  200 => 54,  194 => 51,  188 => 50,  180 => 48,  177 => 47,  171 => 44,  165 => 43,  157 => 41,  151 => 38,  145 => 37,  137 => 35,  135 => 34,  129 => 31,  115 => 22,  112 => 21,  104 => 19,  94 => 17,  91 => 16,  86 => 14,  81 => 13,  78 => 12,  73 => 10,  68 => 9,  65 => 8,  61 => 7,  56 => 6,  54 => 5,  50 => 4,  46 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "extension/dashboard/domovyk_info.twig", "");
    }
}
