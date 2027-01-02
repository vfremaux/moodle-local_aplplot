# moodle-local_aplplot

Extra plotting libraries for the APL (ActiveProLearn) plugins.

This local plugin gathers the graph, gauge, timeline and map libraries shared by the APL plugins, with PHP wrappers to
use them from any Moodle component. It has no page of its own for end users: install it when another plugin asks for it.

Official plugin documentation at : https://ma.formation-enligne.com

## Features

| Library | Entry point | What it draws |
|---|---|---|
| JQPlot | `\local_aplplot\jqplot` | Curves, time curves, bar graphs, labelled maps (x, y), donuts |
| JQWidgets | `local_aplplot` renderer | Bar gauge, progress bar, bullet chart, bar chart, switch button |
| Chart.js (extended) | `\local_aplplot\chart_bar`, `chart_line`, `chart_pie` | Moodle core charts with additional options |
| Simile Timeline | `\local_aplplot\timeline` | Event timelines, for blocks having a timeline configuration |
| Google Maps | `\local_aplplot\googlemaps` | Maps with markers, and address geolocation |
| Sparklines | `sparklines` jQuery plugin | Inline mini graphs |

## Requirements

- A Moodle version supported by the branch you install (see `$plugin->requires` and `$plugin->supported` in `version.php`).
- A Google Maps API key, only if you use the maps.

## Installation

1. Copy the plugin in the `local/aplplot` directory of your Moodle installation.
2. Visit the notifications page (*Site administration > Notifications*) or run `php admin/cli/upgrade.php`.

## Settings

*Site administration > Plugins > Local plugins > Extra plotting libraries for APL plugins*

- **JQPlot simple donut colors** (`donutrenderercolors`): comma separated list of HTML color codes.
- **JQPlot graph shadows** (`jqplotshadows`): draws shadows on the graph shapes.
- **Google Maps SKU API Key** (`googlemapsapikey`): required by the maps. Google Maps is a pay per use service.

## Use in a plugin

Declare the dependency in the `version.php` file of your plugin:

```php
$plugin->dependencies = ['local_aplplot' => ANY_VERSION];
```

### JQPlot

```php
use local_aplplot\jqplot;

// Before the page header is printed.
jqplot::require_jqplot_libs();

// In the page content.
$data = [12, 45, 78];
$ticks = [1, 2, 3];
echo jqplot::print_simple_bargraph('mygraph', $data, $ticks, 'My graph');
```

### JQWidgets

Load the core library and the widget before the page header is printed, then call the renderer:

```php
$PAGE->requires->jquery_plugin('jqwidgets-core', 'local_aplplot');
$PAGE->requires->jquery_plugin('jqwidgets-progressbar', 'local_aplplot');

$renderer = $PAGE->get_renderer('local_aplplot');
echo $renderer->jqw_progress_bar('myprogress', 65, ['width' => 200]);
```

Available widgets: `jqwidgets-bargauge`, `jqwidgets-progressbar`, `jqwidgets-bulletchart`, `jqwidgets-barchart` and
`jqwidgets-switchbutton`.

### Extended Chart.js charts

These classes extend the Moodle core charts and are not autoloaded:

```php
require_once($CFG->dirroot.'/local/aplplot/chartjsplus/chart_pie.php');

$chart = new \local_aplplot\chart_pie();
$chart->add_series(new \core\chart_series('Answers', [10, 20, 30]));
$chart->set_labels(['A', 'B', 'C']);
$chart->add_options(['width' => 400, 'height' => 300]);

echo $PAGE->get_renderer('local_aplplot')->render_chart_pie($chart);
```

## Privacy

The plugin does not store any personal data. The maps are loaded from the Google servers by the browser of the user.

## Third party libraries

The bundled libraries and their licenses are listed in `thirdpartylibs.xml`. They keep their own license: in particular,
JQWidgets is distributed under its own EULA (`jquery/jqwidgets/EULA.pdf`), to be checked before any commercial use.

## License

2015 onwards Valery Fremaux (https://www.activeprolearn.com)

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License
as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.

## Change log

2026060800 (X.X.0005) : Fix time curve graph: missing curve data, Y axis label, plot id and empty data.

2026060800 (X.X.0006) : Mustache lint fixes.

2026060800 (X.X.0007) : Add the Readme.md file, and declare the plugin as stable.
