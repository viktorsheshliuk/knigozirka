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

/* install/step_4.twig */
class __TwigTemplate_946913fae2bff25fef5711072a307296 extends Template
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
        yield ($context["header"] ?? null);
        yield "
<div class=\"container\">
  <header>
    <div class=\"row\">
      <div class=\"col-sm-6\">
        <h1 class=\"pull-left\">4
          <small>/4</small>
        </h1>
        <h3>";
        // line 9
        yield ($context["heading_title"] ?? null);
        yield "
          <br/>
          <small>";
        // line 11
        yield ($context["text_step_4"] ?? null);
        yield "</small>
        </h3>
      </div>
      <div class=\"col-sm-6\">
        <div id=\"logo\" class=\"pull-right hidden-xs\"><img src=\"view/image/logo.png\" alt=\"OpenCart\" title=\"OpenCart\" /></div>
      </div>
    </div>
  </header>
  <div class=\"alert alert-danger alert-dismissible\"><i class=\"fa fa-exclamation-circle\"></i> ";
        // line 19
        yield ($context["error_warning"] ?? null);
        yield " <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button></div>
  <div class=\"visit\">
    <div class=\"row\">
      <div class=\"col-sm-5 col-sm-offset-1 text-center\">
        <p><i class=\"fa fa-shopping-cart fa-5x\"></i></p>
        <a href=\"../\" class=\"btn btn-secondary\">";
        // line 24
        yield ($context["text_catalog"] ?? null);
        yield "</a>
      </div>
      <div class=\"col-sm-5 text-center\">
        <p><i class=\"fa fa-cog fa-5x white\"></i></p>
        <a href=\"../admin/\" class=\"btn btn-secondary\">";
        // line 28
        yield ($context["text_admin"] ?? null);
        yield "</a>
      </div>
    </div>
  </div>
  <div class=\"modules\">
  <div class=\"row\" id=\"extension\">
    <h2 class=\"text-center\"><i class=\"fa fa-circle-o-notch fa-spin\"></i> ";
        // line 34
        yield ($context["text_loading"] ?? null);
        yield "</h2>
  </div>
    <div class=\"row\">
      <div class=\"col-sm-12 text-center\"><a href=\"https://opencartforum.com/files/?utm_source=ocstore3_install&utm_medium=store_link&utm_campaign=ocstore3_install\" target=\"_BLANK\" class=\"btn btn-default\">";
        // line 37
        yield ($context["text_extension"] ?? null);
        yield "</a></div>
    </div>
  </div>
  <div class=\"mailing\">
    <div class=\"row\">
      <div class=\"col-sm-12\"><i class=\"fa fa-envelope-o fa-5x\"></i>
        <h3>";
        // line 43
        yield ($context["text_mail"] ?? null);
        yield "
          <br/>
          <small>";
        // line 45
        yield ($context["text_mail_description"] ?? null);
        yield "</small>
        </h3>
        <a href=\"https://ocstore.com/subscribe/\" target=\"_BLANK\" class=\"btn btn-secondary\">";
        // line 47
        yield ($context["button_mail"] ?? null);
        yield "</a>
      </div>
    </div>
  </div>
  <div class=\"support text-center\">
    <div class=\"row\">
      <div class=\"col-sm-4\">
        <a href=\"https://www.facebook.com/opencartforum\" class=\"icon transition\"><i class=\"fa fa-facebook fa-4x\"></i></a>
        <h3>";
        // line 55
        yield ($context["text_facebook"] ?? null);
        yield "</h3>
        <p>";
        // line 56
        yield ($context["text_facebook_description"] ?? null);
        yield "</p>
        <a href=\"https://www.facebook.com/opencartforum\">";
        // line 57
        yield ($context["text_facebook_visit"] ?? null);
        yield "</a>
      </div>
      <div class=\"col-sm-4\">
        <a href=\"https://opencartforum.com/?utm_source=ocstore_install&utm_medium=forum_link&utm_campaign=ocstore_install\" class=\"icon transition\"><i class=\"fa fa-comments fa-4x\"></i></a>
        <h3>";
        // line 61
        yield ($context["text_forum"] ?? null);
        yield "</h3>
        <p>";
        // line 62
        yield ($context["text_forum_description"] ?? null);
        yield "</p>
        <a href=\"https://opencartforum.com/?utm_source=ocstore_install&utm_medium=forum_link&utm_campaign=ocstore_install\">";
        // line 63
        yield ($context["text_forum_visit"] ?? null);
        yield "</a>
      </div>
      <div class=\"col-sm-4\">
        <a href=\"https://dedicated.ocstore.com/?utm_source=ocstore3_install\" class=\"icon transition\"><i class=\"fa fa-user fa-4x\"></i></a>
        <h3>";
        // line 67
        yield ($context["text_commercial"] ?? null);
        yield "</h3>
        <p>";
        // line 68
        yield ($context["text_commercial_description"] ?? null);
        yield "</p>
        <a href=\"https://dedicated.ocstore.com/?utm_source=ocstore3_install\" target=\"_BLANK\">";
        // line 69
        yield ($context["text_commercial_visit"] ?? null);
        yield "</a>
      </div>
    </div>
  </div>
</div>
";
        // line 74
        yield ($context["footer"] ?? null);
        yield "
<script type=\"text/javascript\"><!--
  \$(document).ready(function() {
    \$.ajax({
      url: '";
        // line 78
        yield ($context["extension"] ?? null);
        yield "',
      type: 'post',
      dataType: 'json',
      success: function(json) {
        if (json['extensions']) {
          html  = '';

          for (i = 0; i < json['extensions'].length; i++) {
            extension = json['extensions'][i];

            html += '<div class=\"col-sm-6 module\">';
            html += '  <a class=\"thumbnail pull-left\" href=\"' + extension['href'] + '\"><img src=\"' + extension['image'] + '\" alt=\"' + extension['name'] + '\" /></a>';
            html += '  <h5>' + extension['name'] + '</h5>';
            html += '  <p>' + extension['price'] + ' <a target=\"_BLANK\" href=\"' + extension['href'] + '\">";
        // line 91
        yield ($context["text_view"] ?? null);
        yield "</a></p>';
            html += '  <div class=\"clearfix\"></div>';
            html += '</div>';
          }

          \$('#extension').html(html);
        } else {
          \$('#extension').fadeOut();
        }
      }
    });
  });
  //--></script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "install/step_4.twig";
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
        return array (  198 => 91,  182 => 78,  175 => 74,  167 => 69,  163 => 68,  159 => 67,  152 => 63,  148 => 62,  144 => 61,  137 => 57,  133 => 56,  129 => 55,  118 => 47,  113 => 45,  108 => 43,  99 => 37,  93 => 34,  84 => 28,  77 => 24,  69 => 19,  58 => 11,  53 => 9,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "install/step_4.twig", "");
    }
}
