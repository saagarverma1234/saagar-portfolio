@extends('site.layout')
@section('title', 'Pendulum Waves: Why a Row of Swings Makes Snakes and Spirals | Saagar Verma')
@section('og_title', 'Pendulum Waves: Why a Row of Swings Makes Snakes and Spirals')
@section('description', 'A row of pendulums with slightly different lengths makes snakes, rows and chaos, then lines up again. Here is why, with the formula for designing your own.')
@section('path', '/articles/pendulum-waves-explained')
@section('og_image', 'https://saagarverma.com/metronomes/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">Hang a row of pendulums, each a little shorter than the one before, pull them all back together and let go. First they swing as one. Then a snake ripples along the row, then two rows, then three, then what looks like chaos, and then, a minute later, they are all back in line. None of the pendulums is connected to any other. The pattern is pure timing.</p>

<h2>One number decides everything: the period</h2>
<p>A pendulum's <em>period</em> is the time it takes to swing out and back once. For small swings it depends almost only on the length of the string and the strength of gravity:</p>
<p class="eq">T = 2&pi; &radic;(L / g)</p>
<p>Here T is the period in seconds, L is the length from the pivot to the centre of the bob in metres, and g is about 9.81 m/s&sup2;. A pendulum about 25 cm long takes roughly one second per swing. Make it four times longer and the period only doubles, because of the square root.</p>
<p>Two things are missing from the formula, and both surprise people. The mass of the bob does not matter, and the size of the swing barely matters as long as it is small. Galileo noticed the second point in the early 1600s, and it is why pendulums made good clocks. For large swings the period does grow a little: at 20 degrees it is roughly 0.8% longer than the formula says. Pendulum-wave builders keep the swings small for exactly this reason.</p>

<h2>Shorter pendulums slowly pull ahead</h2>
<p>Now picture two pendulums released together, one slightly shorter. At first they look identical. But the short one finishes each swing a fraction of a second sooner, and those fractions add up. After enough swings it is half a swing ahead, so the two move in opposite directions. Later it is a whole swing ahead and they look perfectly together again, even though the short one has done one extra swing.</p>
<p>Line up 15 pendulums, each a little shorter than the last, and the same drift happens all along the row at different rates. The neighbours' gaps grow steadily, and that steady growth is what your eye reads as a wave.</p>

<h2>The classic design: one extra swing per pendulum</h2>
<p>The well-known version, used in university lecture demonstrations, picks a cycle time, say 60 seconds. The longest pendulum is cut to make exactly 51 swings in that minute. The next makes 52, the next 53, and so on up to 65 for the fifteenth. Every pendulum completes a whole number of swings in 60 seconds, so at the end of the minute they are all back where they started, in a straight line.</p>
<p>Rearranging the period formula gives the length each pendulum needs:</p>
<p class="eq">L = g &times; (T / 2&pi;)&sup2;, with T = 60 s &divide; (number of swings)</p>
<div class="tbl"><table>
<tr><th>Pendulum</th><th class="n">Swings per minute</th><th class="n">Period</th><th class="n">Length</th></tr>
<tr><td>1 (longest)</td><td class="n">51</td><td class="n">1.176 s</td><td class="n">34.4 cm</td></tr>
<tr><td>2</td><td class="n">52</td><td class="n">1.154 s</td><td class="n">33.1 cm</td></tr>
<tr><td>8</td><td class="n">58</td><td class="n">1.034 s</td><td class="n">26.6 cm</td></tr>
<tr><td>15 (shortest)</td><td class="n">65</td><td class="n">0.923 s</td><td class="n">21.2 cm</td></tr>
</table></div>
<p>The lengths are worked out from the formula above with g = 9.81 m/s&sup2;. Notice how small the steps are: about a centimetre between neighbours at the long end, less at the short end. A few millimetres of error is enough to blur the patterns, which is why good builds have adjustable strings.</p>

<h2>Why you see snakes, rows and spirals</h2>
<p>Because each pendulum makes exactly one more swing per minute than its neighbour, the gap between neighbours grows at the same steady rate for every pair. After time t, neighbour number n is ahead of the first pendulum by n &times; (t / 60) of a swing. The whole pattern is fixed by that one fraction.</p>

<figure class="fig">
<svg viewBox="0 0 600 300" role="img" aria-labelledby="p1t"><title id="p1t">Bob positions of 15 pendulums seen from above at four moments: start in a line, a gentle snake at 5 seconds, two rows at 30 seconds, three rows at 20 seconds.</title>
<text class="t-strong" x="75" y="26" text-anchor="middle" font-size="19">0 s</text>
<text class="t-strong" x="225" y="26" text-anchor="middle" font-size="19">5 s</text>
<text class="t-strong" x="375" y="26" text-anchor="middle" font-size="19">20 s</text>
<text class="t-strong" x="525" y="26" text-anchor="middle" font-size="19">30 s</text>
<line class="ln-soft" x1="75" y1="40" x2="75" y2="270" stroke-width="1"/>
<line class="ln-soft" x1="225" y1="40" x2="225" y2="270" stroke-width="1"/>
<line class="ln-soft" x1="375" y1="40" x2="375" y2="270" stroke-width="1"/>
<line class="ln-soft" x1="525" y1="40" x2="525" y2="270" stroke-width="1"/>
<g class="f-acc">
<circle cx="125" cy="50" r="6"/><circle cx="125" cy="65" r="6"/><circle cx="125" cy="80" r="6"/><circle cx="125" cy="95" r="6"/><circle cx="125" cy="110" r="6"/><circle cx="125" cy="125" r="6"/><circle cx="125" cy="140" r="6"/><circle cx="125" cy="155" r="6"/><circle cx="125" cy="170" r="6"/><circle cx="125" cy="185" r="6"/><circle cx="125" cy="200" r="6"/><circle cx="125" cy="215" r="6"/><circle cx="125" cy="230" r="6"/><circle cx="125" cy="245" r="6"/><circle cx="125" cy="260" r="6"/>
</g>
<g class="f-acc">
<circle cx="275.0" cy="50" r="6"/><circle cx="268.3" cy="65" r="6"/><circle cx="250.0" cy="80" r="6"/><circle cx="225.0" cy="95" r="6"/><circle cx="200.0" cy="110" r="6"/><circle cx="181.7" cy="125" r="6"/><circle cx="175.0" cy="140" r="6"/><circle cx="181.7" cy="155" r="6"/><circle cx="200.0" cy="170" r="6"/><circle cx="225.0" cy="185" r="6"/><circle cx="250.0" cy="200" r="6"/><circle cx="268.3" cy="215" r="6"/><circle cx="275.0" cy="230" r="6"/><circle cx="268.3" cy="245" r="6"/><circle cx="250.0" cy="260" r="6"/>
</g>
<g class="f-acc">
<circle cx="425.0" cy="50" r="6"/><circle cx="350.0" cy="65" r="6"/><circle cx="350.0" cy="80" r="6"/><circle cx="425.0" cy="95" r="6"/><circle cx="350.0" cy="110" r="6"/><circle cx="350.0" cy="125" r="6"/><circle cx="425.0" cy="140" r="6"/><circle cx="350.0" cy="155" r="6"/><circle cx="350.0" cy="170" r="6"/><circle cx="425.0" cy="185" r="6"/><circle cx="350.0" cy="200" r="6"/><circle cx="350.0" cy="215" r="6"/><circle cx="425.0" cy="230" r="6"/><circle cx="350.0" cy="245" r="6"/><circle cx="350.0" cy="260" r="6"/>
</g>
<g class="f-acc">
<circle cx="575" cy="50" r="6"/><circle cx="475" cy="65" r="6"/><circle cx="575" cy="80" r="6"/><circle cx="475" cy="95" r="6"/><circle cx="575" cy="110" r="6"/><circle cx="475" cy="125" r="6"/><circle cx="575" cy="140" r="6"/><circle cx="475" cy="155" r="6"/><circle cx="575" cy="170" r="6"/><circle cx="475" cy="185" r="6"/><circle cx="575" cy="200" r="6"/><circle cx="475" cy="215" r="6"/><circle cx="575" cy="230" r="6"/><circle cx="475" cy="245" r="6"/><circle cx="575" cy="260" r="6"/>
</g>
</svg>
<figcaption>Fifteen bobs seen from above (top = longest pendulum), drawn relative to the first pendulum so only the gaps between them show. At 5 s the row is a smooth snake. At 20 s the bobs sit in three groups (two drawn on one side here, because a third of a swing either way lands at the same place). At 30 s neighbours are exactly half a swing apart: two alternating rows.</figcaption>
</figure>

<ul>
  <li><strong>Early on (a few seconds):</strong> the gaps are tiny, so neighbours look almost the same and the row forms a long, smooth curve. As time passes the curve tightens and travels along the row: the snake.</li>
  <li><strong>At 30 seconds (half the cycle):</strong> every neighbour is exactly half a swing apart. The bobs split into two rows moving in opposite directions, like a zip.</li>
  <li><strong>At 20 seconds (a third):</strong> they fall into three groups. At 15 seconds, four groups, and so on. At 60 &divide; k seconds you see k groups.</li>
  <li><strong>In between:</strong> the groups are not neat, and the row looks random. It is not; every pendulum is doing exactly what it did before.</li>
  <li><strong>At 60 seconds:</strong> every pendulum has done a whole number of swings, and the line is back.</li>
</ul>
<p>Look at the row from the end instead of the side and the snake can look like a twisting spiral. It is the same motion from a different angle.</p>

<h2>Is it really a wave?</h2>
<p>Not in the usual sense. A water wave or a sound wave carries energy from one place to the next. Here nothing passes between the pendulums: cut one string and its neighbours carry on exactly as before. Physicists sometimes call this kind of display a <em>phase wave</em>, because what travels is only the pattern of where each pendulum is in its swing.</p>
<p>Two physicists, James Flaten and Kevin Parendo, pointed out in 2001 that the patterns are also a lesson in <em>aliasing</em>, the effect that makes wagon wheels in films seem to turn backwards. Your eye compares neighbours that are almost a whole swing apart and reads the small leftover as slow motion. The real motion is fast; the pattern you notice is the slow difference.</p>

<h2>How this connects to the metronome game</h2>
<p>Pendulum waves are the opposite of what happens on the Chaos to Order channel. Here the pendulums are deliberately different and deliberately unconnected, so they drift apart in a planned way and only line up when the arithmetic says so. In the <a href="/metronomes/">Metronome Sync Game</a>, the metronomes are almost the same and are connected through a rolling board, so small differences are pulled back together instead of growing.</p>
<p>You can see the drift in the game if you remove the link. Press <strong>Add weights</strong>: the heavy board barely moves, coupling almost vanishes, and the metronomes' tiny tempo differences slowly spread them out, much as a pendulum wave does. Take the weights off and the board pulls them back into step.</p>

<h2>Build a small one</h2>
<ul>
  <li>Use the table, or the formula, to cut strings for 10 to 15 pendulums. Measure to the centre of each bob.</li>
  <li>Hang each bob from two strings in a V so it can only swing in one plane.</li>
  <li>Release them all together with a ruler held against the bobs, using a small swing.</li>
  <li>If a pendulum drifts out of the pattern, shorten its string if it is slow and lengthen it if it is fast, a millimetre at a time.</li>
</ul>
<p>Friction slowly shrinks the swings, so after a few cycles you will need to start again.</p>

<div class="try">
  <p><strong>Try it yourself.</strong> In the game, add the weights and watch the metronomes drift apart, then take them off and watch the board pull them back. It is the same drift as a pendulum wave, with a link that fights it.</p>
  <a class="go" href="/metronomes/">Play the Metronome Sync Game</a>
  <a class="go alt" href="https://www.youtube.com/@chaostoorderlab" rel="noopener" target="_blank">Watch Chaos to Order</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/why-metronomes-sync">Why do metronomes sync on a moving board?</a></li>
  <li><a href="/articles/resonance-small-pushes">Resonance: how small pushes at the right time add up</a></li>
  <li><a href="/articles/euler-verlet-and-rk4">Euler, Verlet and RK4: how simulations move time forward</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Berg, R. E. (1991). Pendulum waves: A demonstration of wave motion using pendula. <em>American Journal of Physics</em> 59, 186&ndash;187. <a href="https://doi.org/10.1119/1.16608" rel="noopener" target="_blank">doi:10.1119/1.16608</a></li>
  <li>Flaten, J. A. &amp; Parendo, K. A. (2001). Pendulum waves: A lesson in aliasing. <em>American Journal of Physics</em> 69, 778&ndash;782. <a href="https://doi.org/10.1119/1.1349543" rel="noopener" target="_blank">doi:10.1119/1.1349543</a></li>
  <li>HyperPhysics, Georgia State University: Simple pendulum. <a href="http://hyperphysics.phy-astr.gsu.edu/hbase/pend.html" rel="noopener" target="_blank">hyperphysics.phy-astr.gsu.edu/hbase/pend.html</a></li>
  <li>Harvard Natural Sciences Lecture Demonstrations: Pendulum waves (the 51-to-65 swings-per-minute design). <a href="https://sciencedemonstrations.fas.harvard.edu/presentations/pendulum-waves" rel="noopener" target="_blank">sciencedemonstrations.fas.harvard.edu</a></li>
</ol>
</article>
@include('site.articles._end')
@endsection
