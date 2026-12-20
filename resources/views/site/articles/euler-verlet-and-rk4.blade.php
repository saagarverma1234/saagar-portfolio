@extends('site.layout')
@section('title', 'Euler, Verlet and RK4: How Simulations Move Time Forward | Saagar Verma')
@section('og_title', 'Euler, Verlet and RK4: How Simulations Move Time Forward')
@section('description', 'Three ways a computer steps a physics world forward in time, why the simplest one slowly goes wrong, which one each of our games uses, and how a fixed time step keeps results the same on every device.')
@section('path', '/articles/euler-verlet-and-rk4')
@section('og_image', 'https://saagarverma.com/metronomes/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">A computer cannot let time flow smoothly. It has to jump: work out where everything will be a sliver of a second from now, move it there, and repeat. The recipe for each jump is called an <em>integrator</em>. The simplest recipe slowly invents energy out of nothing. Two better ones, Verlet and RK4, run almost every serious physics simulation, including the games on this site. Here is how they differ, in plain language.</p>

<h2>The problem every simulation has to solve</h2>
<p>Physics gives us rules for change. Velocity tells you how position changes. Force (divided by mass) tells you how velocity changes. If you know where a pendulum is and how fast it is moving right now, these rules tell you what happens next, but only for an instant, because the moment it moves, the force on it changes too.</p>
<p>A simulation handles this by chopping time into small steps, often written dt or h. For a game it might be 1/120 of a second. In each step, the integrator uses the rules to estimate the new position and velocity. The question is how to make that estimate without errors piling up over thousands of steps.</p>

<h2>Explicit Euler: simple and slowly wrong</h2>
<p>The obvious recipe, named after Leonhard Euler, assumes nothing changes during the step:</p>
<p class="eq">position = position + velocity &times; dt<br>velocity = velocity + acceleration &times; dt</p>
<p>Both lines use the values from the <em>start</em> of the step. For a falling stone that is almost fine. For anything that swings or orbits, it fails in a particular way: it keeps cutting the corner on the outside of the curve. A weight on a spring drifts a little further out on each swing, and the error compounds.</p>
<p>The figure shows this for a weight bouncing on a perfect spring, plotted as position against velocity. The true motion is a circle that repeats forever. Explicit Euler, with about 63 steps per swing, spirals outward. After three swings its swing is more than two and a half times too big.</p>

<figure class="fig">
<svg viewBox="0 0 600 300" role="img" aria-labelledby="e1t"><title id="e1t">Position against velocity for a mass on a spring. Velocity Verlet traces a closed circle. Explicit Euler spirals outwards over three swings.</title>
<line class="ln-soft" x1="150" y1="170" x2="450" y2="170" stroke-width="1"/>
<line class="ln-soft" x1="300" y1="30" x2="300" y2="295" stroke-width="1"/>
<polyline class="acc" stroke-width="2.2" stroke-linejoin="round" points="355.0,170.0 354.4,181.0 351.7,191.8 346.8,201.9 340.0,211.0 331.4,218.5 321.4,224.3 310.3,228.1 298.6,229.5 286.7,228.7 275.1,225.4 264.3,219.9 254.6,212.2 246.6,202.7 240.6,191.7 236.9,179.6 235.6,166.9 236.8,154.1 240.7,141.6 246.9,130.0 255.5,119.8 266.0,111.4 278.0,105.2 291.2,101.4 305.0,100.3 318.9,102.0 332.3,106.5 344.7,113.6 355.5,123.1 364.3,134.7 370.8,147.9 374.5,162.2 375.3,177.2 373.1,192.2 367.9,206.6 359.9,219.8 349.3,231.3 336.6,240.6 322.1,247.2 306.5,250.8 290.2,251.3 274.1,248.5 258.6,242.6 244.5,233.6 232.4,221.8 222.7,207.8 215.9,191.9 212.3,174.9 212.2,157.3 215.7,139.9 222.5,123.3 232.6,108.3 245.6,95.4 261.1,85.3 278.4,78.4 297.0,75.0 316.0,75.3 334.8,79.5 352.5,87.3 368.5,98.7 382.1,113.1 392.7,130.1 399.7,149.0 402.9,169.2 402.1,189.8 397.1,210.0 388.1,229.0 375.5,246.0 359.5,260.4 340.8,271.4 320.1,278.5 298.2,281.5 276.0,280.0 254.2,274.1 233.8,263.9 215.7,249.7 200.6,232.1 189.2,211.6 182.0,189.0 179.4,165.2 181.5,141.1 188.5,117.7 200.1,96.0 215.9,76.7 235.4,60.8 257.9,49.0 282.5,41.8 308.3,39.6 334.3,42.5 359.5,50.7 382.7,63.7 403.2,81.4 419.9,102.9 432.1,127.5 439.3,154.4 441.0,182.4"/>
<circle class="acc2" cx="300" cy="170" r="55" stroke-width="3.5"/>
<circle class="f-acc2" cx="355" cy="170" r="5"/>
<text class="t-acc2" x="300" y="176" text-anchor="middle" font-size="17">Verlet</text>
<text class="t-acc" x="455" y="210" font-size="19">Euler</text>
<text x="456" y="166" font-size="15">position</text>
<text x="306" y="24" font-size="15">velocity</text>
</svg>
<figcaption>Three swings of a mass on a spring with the same step size. The true path is a circle. Velocity Verlet stays on it; explicit Euler spirals out, gaining energy every swing.</figcaption>
</figure>

<p>Smaller steps slow the spiral but never remove it. Run long enough and an explicit-Euler pendulum will eventually loop over the top.</p>

<h2>Semi-implicit Euler: swap two lines</h2>
<p>Now make one change. Update the velocity first, then use the <em>new</em> velocity to move the object:</p>
<p class="eq">velocity = velocity + acceleration &times; dt<br>position = position + velocity &times; dt</p>
<p>This is called semi-implicit or symplectic Euler, and the difference is dramatic. It still makes small errors in each step, but they no longer add up in one direction. The energy wobbles slightly above and below the true value instead of growing. In our spring test, after about 16 swings explicit Euler's energy had grown more than 20,000-fold, while the semi-implicit version was within 5% of the truth and staying there.</p>
<p>The reason is a deep property called <em>symplecticity</em>. Roughly, the method keeps the "area" of a bundle of possible states the same from step to step, just as real frictionless physics does. A method that preserves that structure cannot spiral steadily outward. Many games use semi-implicit Euler because it is as cheap as the naive version and far better behaved.</p>

<h2>Velocity Verlet: the workhorse</h2>
<p>Velocity Verlet goes one step further. It uses the acceleration at both the start and the end of the step, splitting the velocity update into two halves:</p>
<p class="eq">position = position + velocity &times; dt + &frac12; &times; acceleration &times; dt&sup2;<br>new acceleration = forces at the new position &divide; mass<br>velocity = velocity + &frac12; &times; (acceleration + new acceleration) &times; dt</p>
<p>It is also symplectic, it needs only one force calculation per step, and it is much more accurate than either Euler method. If you halve the step size, its error drops by about four times rather than two. It became famous after the physicist Loup Verlet used a version of it in 1967 to simulate the motion of argon atoms, and it is still the standard in molecular dynamics, where millions of atoms are followed for billions of steps.</p>
<p>Its one weakness: it works best when forces depend only on position. When friction or a motor makes force depend on velocity too, the neat structure is lost.</p>

<h2>RK4: four looks before you leap</h2>
<p>The fourth-order Runge&ndash;Kutta method, or RK4, takes a different approach. Instead of one estimate of the slope, it takes four within each step: one at the start, two at the midpoint, one at the end. It then blends them, giving the two midpoint estimates double weight. You can think of it as testing the road ahead several times before committing to a direction.</p>
<p>RK4 needs four force calculations per step, so each step costs about four times as much as Euler. In return it is extremely accurate: halve the step and the error falls by about sixteen times. It is not symplectic, so over very long runs its energy slowly drifts, usually downward. With a sensible step size, though, that drift is tiny. In our spring test, after 16 swings RK4's energy was off by about one part in 70,000.</p>

<div class="tbl"><table>
<tr><th>Method</th><th class="n">Forces per step</th><th>Long-run energy</th><th>Good for</th></tr>
<tr><td>Explicit Euler</td><td class="n">1</td><td>Grows steadily</td><td>Teaching, very short runs</td></tr>
<tr><td>Semi-implicit Euler</td><td class="n">1</td><td>Wobbles, stays close</td><td>Games with many objects</td></tr>
<tr><td>Velocity Verlet</td><td class="n">1</td><td>Wobbles, very close</td><td>Orbits, atoms, springs</td></tr>
<tr><td>RK4</td><td class="n">4</td><td>Drifts very slowly</td><td>Accurate, coupled equations</td></tr>
</table></div>

<h2>What our games use, and why</h2>
<p>The <a href="/metronomes/">Metronome Sync Game</a> uses RK4 with a step of 1/600 of a second, ten steps for every sixtieth of a second on screen. Its equations, from a 2002 physics paper, link every pendulum to a moving board, and the forces depend on velocity: each metronome's escapement pumps energy in and friction takes it out. Energy is not supposed to stay constant here, so the main benefit of a symplectic method does not apply, and RK4's accuracy is worth the extra work. Synchronisation depends on tiny, steady nudges between swings, and an integrator that smeared those nudges could change who wins.</p>
<p>The <a href="/bump-theory/">1 Ball &rarr; 10,000</a> game has the opposite problem: up to tens of thousands of balls, each needing an update. It uses semi-implicit Euler at 120 steps a second. Most of the interesting physics in that game happens in collisions, which are handled separately, and between collisions a ball only feels gravity, where semi-implicit Euler is both cheap and well behaved.</p>

<h2>The fixed time step</h2>
<p>One more detail matters as much as the choice of method. Screens refresh at different rates, and a busy phone may skip frames. If the simulation simply stepped by "however long the last frame took", the results would depend on the device, and a level solved on one phone might fail on another.</p>
<p>The standard fix, described in Glenn Fiedler's well-known essay "Fix Your Timestep!", is an accumulator. Each frame, add the real time that has passed to a running total. While the total holds at least one full step, take a step and subtract it. Whatever is left over carries to the next frame. The physics always advances in identical steps, so the same start gives the same result everywhere.</p>
<p>Both games do this, and both set a limit. The Bump Theory game takes at most five steps per frame; the metronome game at most four of its sixtieth-of-a-second chunks. On a very slow device the simulation runs in slow motion instead of falling further and further behind.</p>

<div class="try">
  <p><strong>Try it yourself.</strong> The metronome game runs 600 RK4 steps every second of simulated time for up to 100 coupled pendulums, right in your browser.</p>
  <a class="go" href="/metronomes/">Play the Metronome Sync Game</a>
  <a class="go alt" href="/bump-theory/">Play 1 Ball &rarr; 10,000</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/why-simulated-balls-gain-energy">Why simulated balls sometimes gain energy</a></li>
  <li><a href="/articles/how-bump-theory-simulations-are-made">How Bump Theory simulations are made</a></li>
  <li><a href="/articles/why-metronomes-sync">Why do metronomes sync on a moving board?</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Hairer, E., Lubich, C. &amp; Wanner, G. (2003). Geometric numerical integration illustrated by the St&ouml;rmer&ndash;Verlet method. <em>Acta Numerica</em> 12, 399&ndash;450. <a href="https://doi.org/10.1017/S0962492902000144" rel="noopener" target="_blank">doi:10.1017/S0962492902000144</a></li>
  <li>Verlet, L. (1967). Computer "experiments" on classical fluids. I. Thermodynamical properties of Lennard-Jones molecules. <em>Physical Review</em> 159, 98&ndash;103. <a href="https://doi.org/10.1103/PhysRev.159.98" rel="noopener" target="_blank">doi:10.1103/PhysRev.159.98</a></li>
  <li>Pantaleone, J. (2002). Synchronization of metronomes. <em>American Journal of Physics</em> 70, 992&ndash;1000. <a href="https://doi.org/10.1119/1.1501118" rel="noopener" target="_blank">doi:10.1119/1.1501118</a></li>
  <li>Fiedler, G. Fix your timestep! Gaffer On Games. <a href="https://gafferongames.com/post/fix_your_timestep/" rel="noopener" target="_blank">gafferongames.com/post/fix_your_timestep</a></li>
</ol>
</article>
@include('site.articles._end')
@endsection
