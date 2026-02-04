<?php
function getColor($value)
{
    return "#" . substr(md5($value), 0, 6);
};
