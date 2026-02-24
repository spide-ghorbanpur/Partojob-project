<?php

namespace Modules\Article\Services;

class ReadingTimeService
{
    const WORDS_PER_MINUTE = 200; // سرعت خواندن استاندارد

    public function calculate(string $content): int
    {
        $plainText = strip_tags($content);
        $cleaned = preg_replace('/[^\p{L}\p{N}\s]/u', '', $plainText);
        $wordCount = count(preg_split('/\s+/u', $cleaned, -1, PREG_SPLIT_NO_EMPTY));
        $wpm = $this->getWordsPerMinute($cleaned);
        return max(1, ceil($wordCount / $wpm));
    }

    private function getWordsPerMinute(string $text): int
    {
        $persianRatio = preg_match_all('/[\p{Old_persian}]/u', $text) / mb_strlen($text);
        return $persianRatio > 0.5 ? 150 : 200;
    }
}
