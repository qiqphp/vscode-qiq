// SYNTAX TEST "text.html.qiq"

{{h $var }}
// <- punctuation.section.embedded.begin.qiq
//^ keyword.operator.escape-type.qiq
//   ^^^^ source.php
//        ^^ punctuation.section.embedded.end.qiq

{{a $url }}
// <- punctuation.section.embedded.begin.qiq
//^ keyword.operator.escape-type.qiq
//   ^^^^ source.php
//        ^^ punctuation.section.embedded.end.qiq

{{c $style }}
// <- punctuation.section.embedded.begin.qiq
//^ keyword.operator.escape-type.qiq
//   ^^^^^^ source.php
//          ^^ punctuation.section.embedded.end.qiq

{{u $query }}
// <- punctuation.section.embedded.begin.qiq
//^ keyword.operator.escape-type.qiq
//   ^^^^^^ source.php
//          ^^ punctuation.section.embedded.end.qiq

{{j $json }}
// <- punctuation.section.embedded.begin.qiq
//^ keyword.operator.escape-type.qiq
//   ^^^^^ source.php
//         ^^ punctuation.section.embedded.end.qiq
