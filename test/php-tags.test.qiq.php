// SYNTAX TEST "text.html.qiq"

<?php $x = 1; ?>
// <- punctuation.section.embedded.begin.php
//    ^^^^^^^ source.php
//            ^^ punctuation.section.embedded.end.php

<?= $var ?>
// <- punctuation.section.embedded.begin.php
//  ^^^^ source.php
//       ^^ punctuation.section.embedded.end.php
