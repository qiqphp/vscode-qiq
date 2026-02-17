// SYNTAX TEST "text.html.qiq"

{{ if ($show): }}
// <- punctuation.section.embedded.begin.qiq
//  ^^^^^^^^^^ source.php
//             ^^ punctuation.section.embedded.end.qiq

{{ foreach ($items as $item): }}
// <- punctuation.section.embedded.begin.qiq
//  ^^^^^^^^^^^^^^^^^^^^^^^^^ source.php
//                            ^^ punctuation.section.embedded.end.qiq

{{ endif }}
// <- punctuation.section.embedded.begin.qiq
//  ^^^^^ source.php
//        ^^ punctuation.section.embedded.end.qiq
