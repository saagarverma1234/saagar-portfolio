@extends('site.layout')
@section('title', 'Why Simulated Balls Sometimes Gain Energy (and How to Stop It) | Saagar Verma')
@section('og_title', 'Why Simulated Balls Sometimes Gain Energy (and How to Stop It)')
@section('description', 'Elastic and inelastic bounces, the coefficient of restitution, and the small coding mistakes that make simulated balls bounce higher and higher, with the fixes used in the Bump Theory game.')
@section('path', '/articles/why-simulated-balls-gain-energy')
@section('og_image', 'https://saagarverma.com/bump-theory/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">Drop a real ball and each bounce is lower than the last. Write your first bouncing-ball program and you often see the opposite: the ball creeps higher every bounce until it flies off the screen. Nothing in your code adds energy on purpose. It sneaks in through the way the computer steps time forward and the way it handles the moment of impact. Here is where it comes from and how to keep it out.</p>

<h2>What a real bounce does</h2>
<p>When a ball hits the floor it squashes, and the squashed rubber pushes back. Some of the energy goes into sound, heat and wobbling, so the ball leaves the floor more slowly than it arrived. Physicists sum this up with one number, the <em>coefficient of restitution</em>, usually written e:</p>
<p class="eq">e = speed leaving the surface &divide; speed arriving at the surface</p>
<p>An e of 1 is a perfectly <em>elastic</em> bounce: no energy lost, the ball returns to the height it fell from. An e of 0 is perfectly <em>inelastic</em>: the ball stops dead, like a lump of clay. Real balls sit in between. Because height depends on speed squared, a ball with e = 0.8 returns to 0.8 &times; 0.8 = 64% of its drop height.</p>
<p>Only the part of the velocity that points into the surface is reversed and shrunk. The part sliding along the surface mostly carries on, apart from friction. In code, with n the unit vector pointing out of the surface, that is:</p>
<p class="eq">v<sub>new</sub> = v &minus; (1 + e) (v &middot; n) n</p>
<p>So in a correct simulation, a bounce can only keep energy the same (e = 1) or lose it (e &lt; 1). If the ball gains energy, something else is wrong.</p>

<h2>Culprit 1: the order of two lines</h2>
<p>A simulation moves time forward in small steps. The most obvious way to write one step, called explicit Euler, is to move the ball using its current velocity, then update the velocity using gravity:</p>
<p class="eq">y = y + v &times; dt<br>v = v &minus; g &times; dt</p>
<p>It looks harmless, but it has a built-in bias. On the way down, it moves the ball using the slower speed from the start of the step, so the ball falls a little less far than it should while still picking up the full speed. Then it bounces with more speed than its height justifies and rises higher than it fell. Over many bounces that error adds up.</p>
<p>We tested this with a ball dropped from 1 metre onto a perfectly elastic floor (e = 1), so the right answer is "back to 1 metre every time". The figure shows what three versions of the code produced.</p>

<figure class="fig">
<svg viewBox="0 0 600 290" role="img" aria-labelledby="b1t"><title id="b1t">Bounce height for 12 bounces. Explicit Euler at 30 steps a second climbs from 1.45 to 7.8 metres. At 120 steps a second it climbs to about 2 metres. Swapping the two lines keeps it at 1 metre.</title>
<line class="ln-soft" x1="60" y1="220" x2="560" y2="220" stroke-width="1.5"/>
<line class="ln-soft" x1="60" y1="197.5" x2="560" y2="197.5" stroke-width="1" stroke-dasharray="4 5"/>
<line class="ln-soft" x1="60" y1="40" x2="60" y2="220" stroke-width="1.5"/>
<text x="52" y="225" text-anchor="end" font-size="16">0</text>
<text x="52" y="202" text-anchor="end" font-size="16">1 m</text>
<text x="52" y="45" text-anchor="end" font-size="16">8 m</text>
<polyline class="acc" stroke-width="2.5" points="80,187.4 120,181.8 160,169.6 200,162.2 240,148.0 280,138.6 320,122.6 360,111.1 400,93.1 440,79.8 480,59.8 520,44.5"/>
<circle class="f-acc" cx="80" cy="187.4" r="4"/><circle class="f-acc" cx="120" cy="181.8" r="4"/><circle class="f-acc" cx="160" cy="169.6" r="4"/><circle class="f-acc" cx="200" cy="162.2" r="4"/><circle class="f-acc" cx="240" cy="148.0" r="4"/><circle class="f-acc" cx="280" cy="138.6" r="4"/><circle class="f-acc" cx="320" cy="122.6" r="4"/><circle class="f-acc" cx="360" cy="111.1" r="4"/><circle class="f-acc" cx="400" cy="93.1" r="4"/><circle class="f-acc" cx="440" cy="79.8" r="4"/><circle class="f-acc" cx="480" cy="59.8" r="4"/><circle class="f-acc" cx="520" cy="44.5" r="4"/>
<polyline class="acc2" stroke-width="2.5" points="80,196.2 120,194.1 160,192.6 200,190.3 240,188.7 280,186.5 320,184.7 360,182.2 400,180.4 440,177.9 480,175.9 520,173.2"/>
<circle class="f-acc2" cx="80" cy="196.2" r="4"/><circle class="f-acc2" cx="120" cy="194.1" r="4"/><circle class="f-acc2" cx="160" cy="192.6" r="4"/><circle class="f-acc2" cx="200" cy="190.3" r="4"/><circle class="f-acc2" cx="240" cy="188.7" r="4"/><circle class="f-acc2" cx="280" cy="186.5" r="4"/><circle class="f-acc2" cx="320" cy="184.7" r="4"/><circle class="f-acc2" cx="360" cy="182.2" r="4"/><circle class="f-acc2" cx="400" cy="180.4" r="4"/><circle class="f-acc2" cx="440" cy="177.9" r="4"/><circle class="f-acc2" cx="480" cy="175.9" r="4"/><circle class="f-acc2" cx="520" cy="173.2" r="4"/>
<text class="t-acc" x="300" y="70" text-anchor="end" font-size="17">explicit Euler, 30 steps/s</text>
<text class="t-acc2" x="560" y="160" text-anchor="end" font-size="17">explicit Euler, 120 steps/s</text>
<text class="t-strong" x="560" y="214" text-anchor="end" font-size="17">lines swapped: stays at 1 m</text>
<text x="300" y="270" text-anchor="middle" font-size="17">bounce 1 to 12</text>
</svg>
<figcaption>Peak height after each bounce of a ball dropped from 1 m with no energy loss. Only the ordering of two lines and the step size differ.</figcaption>
</figure>

<p>With 30 steps a second, the ball was bouncing 7.8 metres high after 12 bounces. Smaller steps slow the leak (about 2 metres after 12 bounces at 120 steps a second) but do not stop it. The real fix costs nothing: swap the two lines, so the velocity is updated first and the new velocity moves the ball. This version, called semi-implicit or symplectic Euler, stayed at 1.0 metre for every bounce in the same test. Our article on <a href="/articles/euler-verlet-and-rk4">Euler, Verlet and RK4</a> explains why such a tiny change matters so much.</p>

<h2>Culprit 2: pushing the ball out of the floor</h2>
<p>Because time moves in steps, the program rarely catches the ball at the exact instant it touches the floor. Usually it finds the ball already a little way <em>inside</em> the floor. The tempting fix is to set the ball's height back to the floor and flip its velocity.</p>
<p>Think about what that does. The ball went slightly deeper than the floor, so it was moving slightly faster than it would be at floor level. Moving it up without slowing it down hands it a little free height on every bounce. With a tiny time step the gift is tiny; with a large step or a fast ball it is easy to see.</p>
<p>Better options:</p>
<ul>
  <li><strong>Mirror the overshoot.</strong> If the ball is 3 mm into the floor, put it 3 mm above, as if it had bounced at the right moment partway through the step.</li>
  <li><strong>Work out the moment of contact.</strong> Find the fraction of the step at which the ball reached the surface, bounce it there, and finish the step with the new velocity.</li>
  <li><strong>Let a little loss win.</strong> With e below 1, the energy taken by each bounce is usually far bigger than the error from a simple push-out.</li>
</ul>

<h2>Culprit 3: tunnelling</h2>
<p>If a ball moves further in one step than the thickness of a wall, it can start a step on one side and end it on the other without ever overlapping. Nothing detects a collision, and the ball passes straight through. Game programmers call this <em>tunnelling</em>. It is not an energy bug as such, but it often appears alongside one, because a ball that has gained speed is more likely to tunnel.</p>
<p>The fix is to test the path, not just the end position. Instead of asking "is the ball inside the wall now?", ask "did the line from where the ball was to where it is now cross the wall?". This is called a <em>swept</em> or <em>continuous</em> collision test. A simple speed limit helps too.</p>

<h2>Culprit 4: overlapping balls</h2>
<p>When many balls collide with each other, a common shortcut is to push any two overlapping balls apart by moving their positions. Each push looks small, but in a tight pile, hundreds of pushes per step can add up to a jittery heap that never settles, or a pile that seems to explode. Engines that handle stacks well separate balls gently over several steps, or solve all the contacts together, and they make sure the separation does not secretly change velocities.</p>

<h2>What the Bump Theory game actually does</h2>
<p>The <a href="/bump-theory/">1 Ball &rarr; 10,000</a> game uses the measures above. Its code, which you can read in the page source, does this:</p>
<ul>
  <li>It takes 120 fixed steps a second and updates velocity before position (semi-implicit Euler).</li>
  <li>Walls and pegs reverse the into-the-surface part of a ball's velocity with e = 0.55, and every wall hit also trims the speed by half a percent. The sides of the board use e = 0.75. So bounces always lose energy.</li>
  <li>Walls are tested by checking whether a ball's centre crossed the wall's line during the step, which stops fast balls tunnelling through thin walls.</li>
  <li>Speed is capped, so no ball can run away.</li>
  <li>Balls do not collide with each other at all. That is a choice for speed, and it also removes culprit 4 entirely.</li>
</ul>
<p>Two parts add energy on purpose. Bumpers kick a ball away at a set minimum speed, like a pinball bumper with a motor behind it. And when a ball goes through a multiplier gate, the new balls spray out at a minimum speed so the stream keeps moving. Those are game rules rather than physics, and because they are deliberate they are under control. The wider method behind the channel's videos is in <a href="/articles/how-bump-theory-simulations-are-made">how Bump Theory simulations are made</a>.</p>

<h2>A quick checklist</h2>
<ul>
  <li>Update velocity, then position. Or use velocity Verlet.</li>
  <li>Use a fixed time step, small enough for your fastest object.</li>
  <li>Never move an object out of a surface without thinking about its speed.</li>
  <li>Test the path for thin walls, not just the end point.</li>
  <li>Track total energy in a debug readout. If it rises with no motor or bumper to explain it, you have a bug.</li>
</ul>

<div class="try">
  <p><strong>Try it yourself.</strong> In the Bump Theory game, watch a ball hit a flat wall and notice that each bounce is lower. Then hit a bumper and see a deliberate energy boost.</p>
  <a class="go" href="/bump-theory/">Play 1 Ball &rarr; 10,000</a>
  <a class="go alt" href="https://www.youtube.com/@bumptheory" rel="noopener" target="_blank">Watch Bump Theory</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/euler-verlet-and-rk4">Euler, Verlet and RK4: how simulations move time forward</a></li>
  <li><a href="/articles/how-bump-theory-simulations-are-made">How Bump Theory simulations are made</a></li>
  <li><a href="/articles/angle-in-angle-out-mirror-geometry">Angle in, angle out: the geometry of mirrors and bouncing balls</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Cross, R. (1999). The bounce of a ball. <em>American Journal of Physics</em> 67, 222&ndash;227. <a href="https://doi.org/10.1119/1.19229" rel="noopener" target="_blank">doi:10.1119/1.19229</a></li>
  <li>Hairer, E., Lubich, C. &amp; Wanner, G. (2003). Geometric numerical integration illustrated by the St&ouml;rmer&ndash;Verlet method. <em>Acta Numerica</em> 12, 399&ndash;450. <a href="https://doi.org/10.1017/S0962492902000144" rel="noopener" target="_blank">doi:10.1017/S0962492902000144</a></li>
  <li>Fiedler, G. Fix your timestep! Gaffer On Games. <a href="https://gafferongames.com/post/fix_your_timestep/" rel="noopener" target="_blank">gafferongames.com/post/fix_your_timestep</a></li>
</ol>
</article>
@include('site.articles._end')
@endsection
