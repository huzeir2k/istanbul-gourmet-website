<template>
  <!-- A painted Grand Bazaar passage opening on the Bosphorus, in layers so it can move. -->
  <div class="scene" role="img" :aria-label="words.scene">
    <div v-for="(arch, i) in arches" :key="arch" class="depth" :data-depth="i">
      <img class="layer vault" :src="arch" alt="" />
    </div>
    <div class="depth" data-depth="4">
      <div class="layer vault opening">
        <img class="layer" :src="view" alt="" />
        <img class="layer ferry" :src="ferry" alt="" />
      </div>
    </div>
    <div class="depth" data-depth="1">
      <div class="layer hang">
        <img class="layer lamp lamp--left" :src="lampLeft" alt="" />
        <img class="layer lamp lamp--right" :src="lampRight" alt="" />
        <img class="layer lamp lamp--centre" :src="lampCentre" alt="" />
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
import { useLanguage } from '../composables/useLanguage.js';

const arches = [arch0, arch1, arch2, arch3];
const { words } = useLanguage();
</script>
