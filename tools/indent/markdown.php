<?php

require('_common.php');

function indent_markdown($snippet): string
{
    return indent_common($snippet, 'Markdown');
}
