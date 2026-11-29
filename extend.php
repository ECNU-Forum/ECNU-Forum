<?php

/*
 * This file is part of Flarum.
 *
 * For detailed copyright and license information, please view the
 * LICENSE file that was distributed with this source code.
 */

use Flarum\Extend;
use Flarum\Frontend\Document;
use Flarum\Api\Serializer\PostSerializer;
use Flarum\Discussion\Event\Started;

return [
    // Register extenders here to customize your forum!
    // Authors follow their own new discussions so they get reply notifications (#33).
    (new Extend\Event)
        ->listen(Started::class, function (Started $event) {
            $state = $event->discussion->stateFor($event->actor);
            $state->subscription = 'follow';
            $state->save();
        }),
    (new Extend\ApiSerializer(PostSerializer::class))
        ->attribute('content', function ($serializer, $post, $attributes) {
            return $post->content;
        }),
    (new Extend\Frontend('forum'))
        ->content(function (Document $document) {
            $document->head[] = '
<script defer src="/js/pangu-4.0.7.min.js"></script>
<script>document.addEventListener("DOMContentLoaded", () => { pangu.autoSpacingPage(); });</script>';
            // Runs after app boot: floor numbers (#54) and a "forgot school email" link in sign-up (#74).
            $document->foot[] = '
<script>
(function () {
  var c = flarum.core.compat, extend = c["extend"].extend;
  extend(c["components/CommentPost"].prototype, "headerItems", function (items) {
    var n = this.attrs.post.number();
    if (n) items.add("floor", m("span.PostFloor", "#" + n), -10);
  });
  extend(c["components/SignUpModal"].prototype, "footer", function (items) {
    var p = items[0];
    if (p && p.children) p.children.unshift(m("a", { href: "/p/2-FAQ", target: "_blank" }, "忘记学校邮箱？"), m("span.SignUpModal-sep", " · "));
  });
  m.redraw();
})();
</script>';
        })
];
