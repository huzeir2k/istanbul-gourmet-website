<template>
  <!-- A painted Grand Bazaar passage opening on the Bosphorus, in layers so it can move.
       Each layer has a day and a night drawing. -->
  <div class="scene" role="img" :aria-label="words.scene">
    <div v-for="(arch, i) in arches" :key="arch.day" class="depth" :data-depth="i">
      <div class="layer vault">
        <img class="layer by-day" :src="arch.day" alt="" />
        <img class="layer by-night" :src="arch.night" alt="" />
      </div>
    </div>
    <div class="depth" data-depth="4">
      <div class="layer vault opening">
        <img class="layer by-day" :src="view" alt="" />
        <img class="layer by-night" :src="viewNight" alt="" />
        <img class="layer moon" :src="moon" alt="" />
        <img class="layer by-night" :src="bridgeNight" alt="" />
        <div class="layer ferry">
          <img class="layer by-day" :src="ferry" alt="" />
          <img class="layer by-night" :src="ferryNight" alt="" />
        </div>
      </div>
    </div>
    <div class="depth" data-depth="1">
      <div class="layer hang">
        <div class="layer lamp lamp--left">
          <img class="layer by-day" :src="lampLeft" alt="" />
          <img class="layer by-night" :src="lampLeftNight" alt="" />
        </div>
        <div class="layer lamp lamp--right">
          <img class="layer by-day" :src="lampRight" alt="" />
          <img class="layer by-night" :src="lampRightNight" alt="" />
        </div>
        <div class="layer lamp lamp--centre">
          <img class="layer by-day" :src="lampCentre" alt="" />
          <img class="layer by-night" :src="lampCentreNight" alt="" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import arch0 from '../../images/site/scene/arch0.svg';
import arch1 from '../../images/site/scene/arch1.svg';
import arch2 from '../../images/site/scene/arch2.svg';
import arch3 from '../../images/site/scene/arch3.svg';
import view from '../../images/site/scene/view.svg';
import ferry from '../../images/site/scene/ferry.svg';
import lampLeft from '../../images/site/scene/lampa.svg';
import lampRight from '../../images/site/scene/lampb.svg';
import lampCentre from '../../images/site/scene/lampc.svg';
import arch0Night from '../../images/site/night/arch0.svg';
import arch1Night from '../../images/site/night/arch1.svg';
import arch2Night from '../../images/site/night/arch2.svg';
import arch3Night from '../../images/site/night/arch3.svg';
import viewNight from '../../images/site/night/view.svg';
import ferryNight from '../../images/site/night/ferry.svg';
import lampLeftNight from '../../images/site/night/lampa.svg';
import lampRightNight from '../../images/site/night/lampb.svg';
import lampCentreNight from '../../images/site/night/lampc.svg';
import moon from '../../images/site/night/moon.svg';
import bridgeNight from '../../images/site/night/bridge.svg';
import { useLanguage } from '../composables/useLanguage.js';

const arches = [
  { day: arch0, night: arch0Night },
  { day: arch1, night: arch1Night },
  { day: arch2, night: arch2Night },
  { day: arch3, night: arch3Night },
];
const { words } = useLanguage();
</script>
