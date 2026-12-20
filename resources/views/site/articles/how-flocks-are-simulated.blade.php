@extends('site.layout')
@section('title', 'How Flocks and Crowds Are Simulated | Saagar Verma')
@section('og_title', 'How Flocks and Crowds Are Simulated')
@section('description', 'Three simple steering rules make a convincing flock of birds. How Craig Reynolds\'s boids work, what real starlings taught scientists, and how the same ideas are used to simulate crowds of people.')
@section('path', '/articles/how-flocks-are-simulated')
@section('og_image', 'https://saagarverma.com/metronomes/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">A murmuration of starlings looks choreographed: thousands of birds turning together, the whole cloud folding and stretching like smoke. Yet there is no leader and no plan. In 1987 a computer graphics researcher showed that three simple rules, followed by each bird on its own, are enough to make a flock that looks real. Those rules, called boids, are still the starting point for simulated flocks, schools and crowds.</p>

<h2>The problem with animating a flock by hand</h2>
<p>Imagine animating 500 birds by drawing each one's path. It would take forever, and the result would probably look wrong, because real flocks have a particular texture: birds keep a comfortable distance, ripples of turning run through the group, and the flock splits around obstacles and joins up again.</p>
<p>Craig Reynolds, then working in computer graphics, took the opposite approach. Instead of scripting the flock, he scripted a single bird and let many copies of it interact. He called his simulated creatures <em>boids</em> and presented them at the SIGGRAPH computer graphics conference in 1987, in a paper titled "Flocks, herds, and schools: a distributed behavioral model".</p>

<h2>The three rules</h2>
<p>Each boid looks only at the flockmates near it, within a certain distance and roughly in front of it. Everything further away is ignored. From those neighbours it works out three steering urges:</p>
<ol>
  <li><strong>Separation:</strong> steer away from neighbours that are too close, so boids do not crowd or collide.</li>
  <li><strong>Alignment:</strong> steer toward the average direction the neighbours are flying in.</li>
  <li><strong>Cohesion:</strong> steer toward the average position of the neighbours, so the boid does not drift off alone.</li>
</ol>

<figure class="fig">
<svg viewBox="0 0 600 260" role="img" aria-labelledby="fl1t"><title id="fl1t">The three boids rules. Separation: the gold boid turns away from neighbours that are too close. Alignment: it turns to match their heading. Cohesion: it turns toward their centre.</title>
<defs><path id="bd" d="M11 0 L-8 7 L-4 0 L-8 -7 Z"/></defs>
<g transform="translate(100 110)">
  <circle class="ln-soft" r="70" stroke-width="1.5" stroke-dasharray="5 5"/>
  <use href="#bd" class="f-dim" transform="translate(-22 -18) rotate(10)"/>
  <use href="#bd" class="f-dim" transform="translate(-18 22) rotate(-15)"/>
  <use href="#bd" class="f-acc" transform="translate(4 2) rotate(0)"/>
  <line class="acc2" x1="10" y1="2" x2="55" y2="2" stroke-width="3" stroke-linecap="round"/><path class="acc2" d="M45 -5 L55 2 L45 9" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<g transform="translate(300 110)">
  <circle class="ln-soft" r="70" stroke-width="1.5" stroke-dasharray="5 5"/>
  <use href="#bd" class="f-dim" transform="translate(-30 -32) rotate(-40)"/>
  <use href="#bd" class="f-dim" transform="translate(30 -28) rotate(-50)"/>
  <use href="#bd" class="f-dim" transform="translate(28 32) rotate(-35)"/>
  <use href="#bd" class="f-acc" transform="translate(0 0) rotate(20)"/>
  <line class="acc2" x1="6" y1="-6" x2="36" y2="-38" stroke-width="3" stroke-linecap="round"/><path class="acc2" d="M24 -36 L36 -38 L33 -26" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<g transform="translate(500 110)">
  <circle class="ln-soft" r="70" stroke-width="1.5" stroke-dasharray="5 5"/>
  <use href="#bd" class="f-dim" transform="translate(30 -40) rotate(0)"/>
  <use href="#bd" class="f-dim" transform="translate(46 -16) rotate(0)"/>
  <use href="#bd" class="f-dim" transform="translate(20 -20) rotate(0)"/>
  <circle class="f-acc2" cx="32" cy="-25" r="4"/>
  <use href="#bd" class="f-acc" transform="translate(-30 30) rotate(0)"/>
  <line class="acc2" x1="-20" y1="22" x2="22" y2="-18" stroke-width="3" stroke-linecap="round" stroke-dasharray="6 5"/>
</g>
<text class="t-strong" x="100" y="215" text-anchor="middle" font-size="21">Separation</text>
<text x="100" y="242" text-anchor="middle" font-size="16">move away if too close</text>
<text class="t-strong" x="300" y="215" text-anchor="middle" font-size="21">Alignment</text>
<text x="300" y="242" text-anchor="middle" font-size="16">match their heading</text>
<text class="t-strong" x="500" y="215" text-anchor="middle" font-size="21">Cohesion</text>
<text x="500" y="242" text-anchor="middle" font-size="16">head for their centre</text>
</svg>
<figcaption>Each boid (gold) only reacts to neighbours inside its local zone (dashed circle). The blue arrow shows the urge each rule produces. A boid adds the three urges together, with weights, to decide how to turn.</figcaption>
</figure>

<p>The three urges are added together, each with its own weight, and the boid turns a little toward the result on every frame. There is a limit on how fast it can turn and how fast it can fly, as a real bird has. That is the whole model. There is no rule that says "form a flock", "turn together" or "split around the tree". Those behaviours come out of the rules interacting, which is why boids are a favourite example of <a href="/articles/chaos-order-and-emergence">emergence</a>.</p>
<p>Reynolds's original version also had obstacle avoidance and a gentle pull toward a goal, so animators could steer the flock along a path while the birds handled the details themselves.</p>

<h2>Why it works</h2>
<p>Each rule fixes a problem the others cause. Cohesion alone would squeeze every boid into one point, but separation stops the crush. Separation alone would scatter them, but cohesion pulls them back. Alignment makes neighbours fly in parallel, which means they stay neighbours for longer, so the group holds together even while it turns.</p>
<p>Because each boid only sees nearby flockmates, information travels through the flock in a wave. One boid swerves to avoid an obstacle, its neighbours align with it, their neighbours align with them, and a turn ripples across the group. That ripple is exactly the look of a real murmuration.</p>
<p>The weights matter. Turn up separation and you get a loose, nervous swarm. Turn up alignment and you get a tight, fast stream like a school of fish. Tuning these numbers is most of the craft of a good flock.</p>

<h2>From the screen to the cinema</h2>
<p>Reynolds's team showed boids in a short animated film at the same 1987 conference. The first feature film to use the technique, according to Reynolds's own account, was Tim Burton's <em>Batman Returns</em> in 1992, for its swarms of bats and its army of penguins. Since then, descendants of the idea have been used for herds, schools of fish and battle crowds in films and games.</p>

<h2>What physicists added</h2>
<p>In 1995 the physicist Tam&aacute;s Vicsek and colleagues stripped the idea down even further. In their model, every particle moves at the same constant speed. At each step it simply takes the average direction of its neighbours within a fixed radius, plus a small random error. That is alignment with noise and nothing else.</p>
<p>They found something striking. With lots of noise or few particles, everyone wanders randomly. Reduce the noise or pack the particles closer and, past a certain point, the whole group suddenly starts moving in one direction. It is a phase transition, like water freezing, and it is closely related to the sudden onset of synchronisation in crowds of metronomes described in our article on <a href="/articles/why-metronomes-sync">why metronomes sync</a>. In both cases, a weak local pull beats random disorder once it is strong enough.</p>

<h2>What real starlings do</h2>
<p>For a long time nobody could check these models against real flocks, because tracking every bird in three dimensions is hard. In 2008 a team led by Michele Ballerini filmed starling flocks over Rome with several synchronised cameras and reconstructed the positions of individual birds.</p>
<p>Their key finding was about who counts as a neighbour. The models usually assumed a fixed distance: react to every bird within so many metres. Real starlings did not behave like that. Each bird appeared to interact with a fixed <em>number</em> of nearest neighbours, about six or seven, however near or far they were. The researchers called this a <em>topological</em> rule, as opposed to a metric one.</p>
<p>That small difference has a big effect. With a distance rule, a flock that spreads out would lose its connections and fall apart. With a "nearest seven" rule, each bird stays connected however the flock stretches and squeezes, which matches the way murmurations change density constantly without breaking up.</p>

<h2>Simulating crowds of people</h2>
<p>People in a crowd are not birds, but the same approach works: give each person simple local rules and let the crowd emerge. A well-known example is the <em>social force model</em> published by Dirk Helbing and P&eacute;ter Moln&aacute;r in 1995. Each pedestrian feels a pull toward where they want to go, a push away from walls, and a push away from other people that grows as they get closer.</p>
<p>From those rules come effects you can see in any busy station. Lanes form naturally when people walk in opposite directions along a corridor. At a narrow doorway, people going in and out tend to take turns in bursts. Planners use descendants of models like this to test the layout of stadium exits and stations before they are built.</p>

<h2>Write your own</h2>
<p>A basic boids program fits on a page. For each boid, find the neighbours within a radius. Add up a separation vector (away from each close neighbour, stronger when closer), an alignment vector (their average velocity minus yours) and a cohesion vector (their average position minus yours). Multiply each by a weight, add the result to the velocity, cap the speed and move. With a few hundred boids you will see a flock within minutes.</p>
<p>The main practical trick is speed. Checking every boid against every other gets slow fast: 1,000 boids means about a million pairs per frame. Dividing the space into a grid and only checking nearby cells fixes this, and it is the same trick the Bump Theory game uses to find which pieces each ball might hit.</p>

<div class="try">
  <p><strong>See emergent order for yourself.</strong> None of our games is a flock simulator, but the Metronome Sync Game shows the same principle: 100 metronomes, each only pushed by a shared board, fall into one rhythm with no leader.</p>
  <a class="go" href="/metronomes/">Play the Metronome Sync Game</a>
  <a class="go alt" href="https://www.red3d.com/cwr/boids/" rel="noopener" target="_blank">Craig Reynolds&rsquo;s boids page</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/chaos-order-and-emergence">Chaos, order and emergence</a></li>
  <li><a href="/articles/why-metronomes-sync">Why do metronomes sync on a moving board?</a></li>
  <li><a href="/articles/euler-verlet-and-rk4">Euler, Verlet and RK4: how simulations move time forward</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Reynolds, C. W. (1987). Flocks, herds and schools: a distributed behavioral model. <em>ACM SIGGRAPH Computer Graphics</em> 21(4), 25&ndash;34. <a href="https://doi.org/10.1145/37402.37406" rel="noopener" target="_blank">doi:10.1145/37402.37406</a></li>
  <li>Reynolds, C. Boids: background and update. <a href="https://www.red3d.com/cwr/boids/" rel="noopener" target="_blank">red3d.com/cwr/boids</a></li>
  <li>Vicsek, T., Czir&oacute;k, A., Ben-Jacob, E., Cohen, I. &amp; Shochet, O. (1995). Novel type of phase transition in a system of self-driven particles. <em>Physical Review Letters</em> 75, 1226&ndash;1229. <a href="https://doi.org/10.1103/PhysRevLett.75.1226" rel="noopener" target="_blank">doi:10.1103/PhysRevLett.75.1226</a></li>
  <li>Ballerini, M. et al. (2008). Interaction ruling animal collective behavior depends on topological rather than metric distance: evidence from a field study. <em>PNAS</em> 105, 1232&ndash;1237. <a href="https://doi.org/10.1073/pnas.0711437105" rel="noopener" target="_blank">doi:10.1073/pnas.0711437105</a></li>
  <li>Helbing, D. &amp; Moln&aacute;r, P. (1995). Social force model for pedestrian dynamics. <em>Physical Review E</em> 51, 4282&ndash;4286. <a href="https://doi.org/10.1103/PhysRevE.51.4282" rel="noopener" target="_blank">doi:10.1103/PhysRevE.51.4282</a></li>
</ol>
</article>
@include('site.articles._end')
@endsection
