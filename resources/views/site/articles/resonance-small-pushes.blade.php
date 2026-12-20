@extends('site.layout')
@section('title', 'Resonance: How Small Pushes at the Right Time Add Up | Saagar Verma')
@section('og_title', 'Resonance: How Small Pushes at the Right Time Add Up')
@section('description', 'Why a child on a swing goes higher with tiny pushes, what limits resonance, why the Tacoma Narrows Bridge is a poor example of it, and what the Shake motor in our metronome game is doing.')
@section('path', '/articles/resonance-small-pushes')
@section('og_image', 'https://saagarverma.com/metronomes/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">Push a child on a swing once and not much happens. Push gently every time the swing comes back to you, and within a minute it is going high. Each push is small; what makes the difference is that every push arrives at the right moment. That is resonance, and it explains a lot, from musical instruments to why engineers worry about footsteps on bridges.</p>

<h2>Everything that wobbles has a favourite rhythm</h2>
<p>A swing, a guitar string, a wine glass and a tall building all have something in common. Pull them to one side and let go, and they move back and forth at a particular rate. This is their <em>natural frequency</em>. For a swing it is set by the length of the chains, for a string by its length, tension and weight, for a glass by its shape and the stiffness of the glass.</p>
<p>Left alone, the motion fades, because friction and air resistance take a little energy on every swing. Physicists call that loss <em>damping</em>.</p>

<h2>Pushing in time</h2>
<p>Now add a repeated push. If the pushes come at the natural frequency, each one arrives as the swing starts moving away from you, so the force always points the same way as the motion. Every push adds energy, and the swing climbs higher until the energy lost to damping on each swing equals the energy you add. That balance point can be very high when damping is low.</p>
<p>If the pushes come at the wrong rate, some arrive while the swing is moving towards you. Those take energy away. Over many swings the helpful pushes and the unhelpful ones roughly cancel, and the swing never gets far. The size of the response depends far more on the timing than on how hard you push.</p>

<figure class="fig">
<svg viewBox="0 0 600 300" role="img" aria-labelledby="r1t"><title id="r1t">Resonance curves: response against driving frequency. A lightly damped system has a tall narrow peak at its natural frequency; a heavily damped one has a low wide hump.</title>
<line class="ln" x1="60" y1="250" x2="570" y2="250" stroke-width="2"/>
<line class="ln" x1="60" y1="250" x2="60" y2="30" stroke-width="2"/>
<path class="acc" d="M60 241.0 L76 240.7 L92 240.4 L108 240.0 L124 239.5 L140 239.0 L156 238.3 L172 237.4 L188 236.3 L204 234.9 L220 233.0 L236 230.4 L252 226.6 L268 220.8 L284 211.2 L300 193.3 L316 152.1 L324 113.3 L332 70.9 L338 49.0 L340 46.0 L342 47.6 L348 64.7 L356 101.6 L364 133.8 L372 156.3 L388 182.7 L404 196.6 L420 205.0 L436 210.6 L452 214.6 L468 217.6 L484 219.9 L500 221.8 L516 223.3 L532 224.5 L548 225.6 L564 226.5" stroke-width="3.5" stroke-linejoin="round"/>
<path class="acc2" d="M60 241.0 L92 240.0 L124 238.5 L156 236.4 L188 233.4 L220 229.3 L252 224.1 L284 218.2 L316 213.0 L340 211.0 L364 212.0 L396 215.6 L428 219.4 L460 222.4 L492 224.7 L524 226.4 L564 228.0" stroke-width="3.5" stroke-linejoin="round"/>
<line class="ln-soft" x1="340" y1="30" x2="340" y2="250" stroke-width="2" stroke-dasharray="6 6"/>
<text x="340" y="278" text-anchor="middle" font-size="19">natural frequency</text>
<text x="565" y="278" text-anchor="end" font-size="17">pushing rate &rarr;</text>
<text x="48" y="140" text-anchor="middle" font-size="17" transform="rotate(-90 48 140)">size of swing</text>
<text class="t-acc" x="372" y="62" font-size="19">little damping</text>
<text class="t-acc2" x="430" y="200" font-size="19">lots of damping</text>
</svg>
<figcaption>How big the motion gets for the same size of push at different rates. With little damping (gold) there is a tall, narrow peak: get the timing right and the motion is huge, get it slightly wrong and it is small. With lots of damping (blue) the peak is low and broad.</figcaption>
</figure>

<h2>Sharp peaks and broad peaks</h2>
<p>The figure shows the trade-off. A system that loses energy slowly, like a good bell or a wine glass, has a tall, narrow resonance peak. It responds hugely to exactly the right frequency and hardly at all to frequencies just beside it. A heavily damped system, like a car's suspension with good shock absorbers, has a low, broad peak, which is exactly what you want in a car.</p>
<p>Engineers describe this with a single number called the <em>quality factor</em>, or Q. A high Q means low damping, a sharp peak and a long ring after you stop pushing. Tap a wine glass and it rings for a while: high Q. Tap a cardboard box and it thuds: low Q.</p>

<h2>Where resonance shows up</h2>
<ul>
  <li><strong>Music.</strong> A guitar body and a violin body are shaped so that their resonances amplify the strings. A tuning fork's sound is loud only when its stem touches a table, which resonates with it and moves more air.</li>
  <li><strong>Radios.</strong> Tuning a radio means adjusting a circuit's natural frequency until it matches one station. It then responds strongly to that station and weakly to all the others: a high-Q peak in action.</li>
  <li><strong>Wine glasses.</strong> A loud, steady tone matched to the ring of a glass can make its rim flex further on each cycle. With enough volume and a thin glass it can crack, though it takes a precise tone and a lot of sound.</li>
  <li><strong>Machines.</strong> Washing machines shake hardest as the drum speeds up through one particular spin rate, then calm down as it passes it. That rate matches a natural frequency of the machine on its springs.</li>
</ul>

<h2>The bridge that is not a good example</h2>
<p>The Tacoma Narrows Bridge in Washington State twisted itself apart in a steady wind in November 1940, four months after it opened. Films of it are often shown as the classic case of resonance, as though the wind gusted in time with the bridge. That is not what happened.</p>
<p>The wind that day was fairly steady, not rhythmic. The problem was the shape of the bridge deck. As it twisted, the way air flowed around it changed in a way that pushed it further in the direction it was already twisting, feeding energy in on every cycle. The motion created its own well-timed push. Engineers call this <em>aeroelastic flutter</em>, a self-excited vibration, and it is different from a system being driven by a rhythm from outside. Two engineers, K. Yusuf Billah and Robert Scanlan, wrote a well-known paper in 1991 asking physics textbooks to stop calling it simple resonance.</p>
<p>Real cases of driven resonance in structures do exist. London's Millennium Bridge wobbled in 2000 because walkers' footsteps fell into time with its sideways sway, which made the sway grow; that story is in our article on <a href="/articles/why-metronomes-sync">why metronomes sync</a>.</p>

<h2>When the push takes over: entrainment</h2>
<p>Resonance is about a steady push making something swing more. Something related happens with oscillators that already run themselves, like metronomes, clocks or heart cells. A steady outside rhythm can do more than make them swing bigger: if it is strong enough and close enough in tempo, it can drag them onto its own beat. This is called <em>entrainment</em>, and it is the idea behind the Shake button in our game.</p>
<p>In the <a href="/metronomes/">Metronome Sync Game</a>, the metronomes are dialled to 208 ticks a minute and the motor rocks the board at 229, which is 1.1 times faster. Turn it on and watch the <strong>BEAT NOW</strong> readout. When we ran the game's engine with the motor on, the crowd locked onto the motor's tempo, about 229, within seconds. The metronomes gave up their own tempo because the motor pushes on every one of them in the same rhythm, and a 10% difference is close enough for that push to win.</p>
<p>Turn the motor off and the crowd keeps its sync but settles back to a beat of its own, a little above the 208 on the dial (about 218 in our runs, because metronomes swinging together on a free board run slightly fast). Set the motor much further from the metronomes' tempo, in a real experiment, and it would stop winning: the further apart the rhythms, the stronger the push needed to lock them together.</p>

<h2>A few things to try</h2>
<ul>
  <li>On a swing, push at every second return instead of every return. It still works, more slowly. Pushing at a whole-number fraction of the natural rate still lands each push at a helpful moment.</li>
  <li>Hold a long ruler flat on a table edge with part of it sticking out, and flick it. Then shorten the overhang. The note rises because the natural frequency goes up.</li>
  <li>In the game, start the <em>Shake at 229</em> challenge and compare how fast the crowd syncs with the motor on and with it off.</li>
</ul>

<div class="try">
  <p><strong>Try it yourself.</strong> Turn on Shake, watch BEAT NOW climb to the motor's tempo, then switch it off and see where the crowd settles.</p>
  <a class="go" href="/metronomes/">Play the Metronome Sync Game</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/metronome-sync-game-guide">How to beat every challenge in the Metronome Sync Game</a></li>
  <li><a href="/articles/pendulum-waves-explained">Pendulum waves: why a row of swings makes snakes and spirals</a></li>
  <li><a href="/articles/how-your-brain-finds-the-beat">How your brain finds the beat</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Billah, K. Y. &amp; Scanlan, R. H. (1991). Resonance, Tacoma Narrows bridge failure, and undergraduate physics textbooks. <em>American Journal of Physics</em> 59, 118&ndash;124. <a href="https://doi.org/10.1119/1.16590" rel="noopener" target="_blank">doi:10.1119/1.16590</a></li>
  <li>HyperPhysics, Georgia State University: Driven oscillator and resonance. <a href="http://hyperphysics.phy-astr.gsu.edu/hbase/oscdr.html" rel="noopener" target="_blank">hyperphysics.phy-astr.gsu.edu/hbase/oscdr.html</a></li>
  <li>Strogatz, S. H. et al. (2005). Crowd synchrony on the Millennium Bridge. <em>Nature</em> 438, 43&ndash;44. <a href="https://doi.org/10.1038/438043a" rel="noopener" target="_blank">doi:10.1038/438043a</a></li>
  <li>Pantaleone, J. (2002). Synchronization of metronomes. <em>American Journal of Physics</em> 70, 992&ndash;1000. <a href="https://doi.org/10.1119/1.1501118" rel="noopener" target="_blank">doi:10.1119/1.1501118</a></li>
</ol>
</article>
@include('site.articles._end')
@endsection
