// SYNTAX TEST "text.html.qiq"

{{~ foreach ($items as $item): ~}}
// <- punctuation.section.embedded.begin.qiq
//^ keyword.operator.whitespace-control.qiq
//   ^^^^^^^^^^^^^^^^^^^^^^^^^ source.php
//                             ^ keyword.operator.whitespace-control.qiq
//                              ^^ punctuation.section.embedded.end.qiq

{{~h $var ~}}
// <- punctuation.section.embedded.begin.qiq
//^ keyword.operator.whitespace-control.qiq
// ^ keyword.operator.escape-type.qiq
//    ^^^^ source.php
//        ^ keyword.operator.whitespace-control.qiq
//         ^^ punctuation.section.embedded.end.qiq
