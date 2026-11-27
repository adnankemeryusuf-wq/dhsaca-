<?php
/**
 * app/views/layouts/print.php
 *
 * Pass-through layout for print-ready views.
 * The view itself is a full HTML document (with <!DOCTYPE html>, <head>, etc.),
 * so we echo the content directly — no wrapping, no navbar, no footer.
 */
echo $content;