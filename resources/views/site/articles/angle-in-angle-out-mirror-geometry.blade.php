@extends('site.layout')
@section('title', 'Angle In, Angle Out: The Geometry of Mirrors and Bouncing Balls | Saagar Verma')
@section('og_title', 'Angle In, Angle Out: The Geometry of Mirrors and Bouncing Balls')
@section('description', 'The law of reflection, the unfolding trick for predicting where a bounce goes, why two mirrors at a right angle send light straight back, and how kaleidoscopes and mirror boxes work.')
@section('path', '/articles/angle-in-angle-out-mirror-geometry')
@section('og_image', 'https://saagarverma.com/bump-theory/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">A ray of light hitting a mirror leaves at the same angle it arrived. That one rule, older than Euclid, is enough to predict a snooker bank shot, explain why astronauts left mirrors on the Moon, and solve the mirror levels in 1 Ball &rarr; 10,000. The trick is to stop thinking about the bounce and start thinking about the reflection.</p>

<h2>The law of reflection</h2>
<p>Draw a line sticking straight out of the mirror at the point where the light hits. Physicists call it the <em>normal</em>. The angle between the incoming ray and the normal is the angle of incidence. The angle between the outgoing ray and the normal is the angle of reflection. The law says they are equal, and that the incoming ray, the outgoing ray and the normal all lie in the same flat plane.</p>
<p>There is a simple way to see why it works for a ball. Split the ball's velocity into two parts: the part along the wall and the part straight into it. A perfect bounce leaves the along-the-wall part alone and flips the into-the-wall part. Keep one, flip the other, and the angle out matches the angle in.</p>

<figure class="fig">
<svg viewBox="0 0 600 300" role="img" aria-labelledby="mr1t"><title id="mr1t">A ray hits a mirror and leaves at the same angle to the normal. Its mirror image continues in a straight line behind the mirror.</title>
<line class="ln" x1="40" y1="200" x2="560" y2="200" stroke-width="4"/>
<text x="548" y="190" text-anchor="end" font-size="18">mirror</text>
<line class="ln-soft" x1="300" y1="60" x2="300" y2="200" stroke-width="2" stroke-dasharray="6 6"/>
<text x="300" y="50" text-anchor="middle" font-size="17">normal</text>
<line class="acc" x1="130" y1="70" x2="300" y2="200" stroke-width="4" stroke-linecap="round"/>
<line class="acc" x1="300" y1="200" x2="470" y2="70" stroke-width="4" stroke-linecap="round"/>
<path class="acc" d="M458 87 L470 70 L450 75" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
<line class="acc2" x1="300" y1="200" x2="470" y2="330" stroke-width="3" stroke-dasharray="7 6"/>
<path class="ln" d="M300 150 A50 50 0 0 0 260 170" stroke-width="2"/>
<path class="ln" d="M300 150 A50 50 0 0 1 340 170" stroke-width="2"/>
<text class="t-strong" x="262" y="140" text-anchor="middle" font-size="18">i</text>
<text class="t-strong" x="338" y="140" text-anchor="middle" font-size="18">r</text>
<text class="t-acc" x="120" y="60" font-size="19">light in</text>
<text class="t-acc" x="440" y="60" font-size="19">light out</text>
<text class="t-acc2" x="390" y="240" font-size="18">straight line to the image</text>
</svg>
<figcaption>The angle in (i) equals the angle out (r). The dashed blue line is the same path "unfolded": it carries straight on into the world behind the mirror.</figcaption>
</figure>

<h2>The unfolding trick</h2>
<p>Here is the most useful idea in this article. Look again at the dashed line in the diagram. If you reflect the outgoing ray in the mirror, it lines up perfectly with the incoming ray. In other words, a bounce is the same as carrying straight on into a mirror-image copy of the world.</p>
<p>That turns a bounce problem into a straight-line problem. Say you want to hit a target by bouncing off one wall. Reflect the target across the wall, aim straight at the reflected target, and the real bounce will land on the real target. This is also why your image in a bathroom mirror appears to stand as far behind the glass as you stand in front of it: the light reaching your eye travels the same distance as if it came in a straight line from that point behind the mirror.</p>
<p>The trick works for several bounces too. For two walls, reflect the target in the second wall, then reflect that image in the first wall, and aim at the result. Snooker and pool players use a rough version of this for bank shots, though real balls spin and lose some speed in the cushion, so the angle is not quite perfect.</p>
<p>The unfolding trick also explains a famous fact first worked out by Hero of Alexandria: light reflecting off a mirror takes the shortest possible path between two points that touches the mirror. Unfold the path and it becomes a straight line, and a straight line is the shortest route there is.</p>

<h2>Two mirrors at a right angle send light straight back</h2>
<p>Put two mirrors together at 90&deg;, like the inside corner of a box. Fire a ray into the corner and it bounces off one mirror, then the other, and leaves travelling exactly opposite to how it came in, whatever angle it arrived at.</p>
<p>The velocity picture makes this easy. The first mirror flips the sideways part of the motion; the second flips the up-and-down part. Flip both and you have reversed the direction entirely. Add a third mirror at right angles to the other two and the same thing happens in three dimensions. That shape is a <em>corner-cube retroreflector</em>, and it is what makes bicycle reflectors and road signs shine back at the driver whose headlights hit them.</p>
<p>It is also why the Apollo 11, 14 and 15 crews left panels of corner cubes on the Moon. Observatories on Earth fire laser pulses at them and time the echo. Because the reflectors send light back towards its source, a tiny fraction of the photons returns to the same telescope, and the timing measures the distance to the Moon to within centimetres. Those measurements have shown that the Moon is slowly moving away from Earth, by about 3.8 centimetres a year.</p>

<h2>Kaleidoscopes: mirrors at an angle</h2>
<p>Two mirrors at an angle make many images, because each image is reflected again in the other mirror. If the angle divides evenly into 360&deg;, the images close up into a neat ring. At 90&deg; you see the object plus three images, four copies in all. At 60&deg; you see six copies, and at 45&deg;, eight. In general the number of copies is 360 divided by the angle.</p>
<p>The Scottish scientist David Brewster turned this into the kaleidoscope and patented it in 1817. Most kaleidoscopes use three mirrors in a triangular tube with 60&deg; corners, so the images repeat across the whole view rather than around a single point. Unfold the triangle again and again and it tiles the flat plane, and every tile shows the same bits of coloured glass, flipped.</p>

<h2>Boxes of mirrors and billiard tables</h2>
<p>Mathematicians study a puzzle called mathematical billiards: a single ball, no friction, bouncing forever inside a shape. The unfolding trick makes a rectangular table easy. Unfold the table across each wall it hits and the ball's path becomes one straight line across a grid of copies of the table.</p>
<p>That leads to a lovely result. If the slope of that straight line is a ratio of whole numbers, the line eventually passes through a copy of its starting point heading the same way, so the ball repeats its path forever. If the slope is an irrational number, it never repeats, and over time the ball passes as close as you like to every point on the table. A ball in a mirror box is either in a loop or it explores everywhere.</p>
<p>Other shapes are harder. In a circle, every chord a ball travels makes the same angle with the wall, so the ball never gets closer to the centre than its first path. In a stadium shape (a rectangle with round ends) the motion becomes chaotic, with tiny differences in the starting angle growing quickly. That is the kind of behaviour covered in <a href="/articles/chaos-order-and-emergence">chaos, order and emergence</a>.</p>

<h2>Mirrors in 1 Ball &rarr; 10,000</h2>
<p>Several levels of the game are built on these ideas, and they borrow from Bump Theory's videos of light bouncing in mirrors:</p>
<ul>
  <li><strong>Mirror</strong> (level 8) asks you to tilt one wall so the ball bounces towards your gates. Use the unfolding trick: imagine the gate reflected in the wall and aim the ball's fall line at the reflection.</li>
  <li><strong>Light zigzag</strong> sends the stream down between two rows of mirrors, like a beam in a light guide. Gates placed where the bounces cross catch the whole stream.</li>
  <li><strong>Kaleidoscope</strong> uses four mirrors, and the level's tip is "find where the light goes". Trace one ball, bounce by bounce, before placing anything.</li>
  <li><strong>Mirror box</strong> is a ring of walls that keeps balls bouncing around inside it, so a gate in the box can be crossed by many balls from many directions.</li>
</ul>
<p>One honest caveat: game balls are not light. They fall under gravity, so their paths between bounces are curves rather than straight lines, and the walls absorb some of the speed going into them, so balls leave a little flatter than a perfect mirror would send them. The rule is still the best first guess, and it is why the advice in the <a href="/articles/1-ball-to-10000-strategy-guide">strategy guide</a> is to drop once and watch before you place anything.</p>

<div class="try">
  <p><strong>Try it yourself.</strong> Play the Mirror level and aim at the reflected gate, not the real one. Or stand two hand mirrors at a right angle and look into the corner: your face looks back at you the right way round, because each mirror undoes the other's flip.</p>
  <a class="go" href="/bump-theory/">Play 1 Ball &rarr; 10,000</a>
  <a class="go alt" href="https://www.youtube.com/@bumptheory" rel="noopener" target="_blank">Watch Bump Theory</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/1-ball-to-10000-strategy-guide">1 Ball to 10,000: a strategy guide for three stars</a></li>
  <li><a href="/articles/why-simulated-balls-gain-energy">Why simulated balls sometimes gain energy</a></li>
  <li><a href="/articles/how-bump-theory-simulations-are-made">How Bump Theory simulations are made</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Ling, S. J., Sanny, J. &amp; Moebs, W. <em>University Physics Volume 3</em>, section 1.2: The Law of Reflection. OpenStax. <a href="https://openstax.org/books/university-physics-volume-3/pages/1-2-the-law-of-reflection" rel="noopener" target="_blank">openstax.org</a></li>
  <li>Dickey, J. O. et al. (1994). Lunar Laser Ranging: a continuing legacy of the Apollo program. <em>Science</em> 265, 482&ndash;490 (reports the 3.8 cm a year recession). <a href="https://doi.org/10.1126/science.265.5171.482" rel="noopener" target="_blank">doi:10.1126/science.265.5171.482</a></li>
  <li>Encyclopaedia Britannica. Kaleidoscope (Brewster's 1817 patent). <a href="https://www.britannica.com/technology/kaleidoscope" rel="noopener" target="_blank">britannica.com</a></li>
  <li>Tabachnikov, S. (2005). <em>Geometry and Billiards</em>. American Mathematical Society, Student Mathematical Library vol. 30. <a href="https://doi.org/10.1090/stml/030" rel="noopener" target="_blank">doi:10.1090/stml/030</a></li>
  <li>Wall-bounce behaviour in the game is from its source: <a href="/bump-theory/sim.js">sim.js</a>.</li>
</ol>
</article>
@include('site.articles._end')
@endsection
