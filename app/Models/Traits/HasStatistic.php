<?php

namespace App\Models\Traits;

use DateTime;
use Adbar\Dot;

/**
 *  Statistic trait, to show time and memory usage
 */
trait HasStatistic
{

  /**
   * Store statistic data
   *
   * @var object|array
   */
  protected $statistics;

  /**
   * Starting statistic
   *
   * @return App\Traits\Statistics
   */
  public function statistic_start()
  {
    $this->statistics = new Dot(null);
    $this->statistics->add("statistic.time.start", microtime(TRUE));
    $this->statistics->add("statistic.time.started_at", date('Y-m-d H:i:s'));
    $this->statistics->add("statistic.memory.before_use", round(memory_get_usage() / 1048576, 2));
    return $this;
  }

  /**
   * Finishing statistic
   *
   * @param boolean $print
   * @return App\Traits\Statistics
   */
  public function statistic_finish($print = false)
  {
    $this->statistics->add("statistic.time.finish", microtime(TRUE));
    $this->statistics->add("statistic.time.finished_at", date('Y-m-d H:i:s'));
    $this->statistics->add("statistic.memory.after_use", round(memory_get_usage() / 1048576, 2));
    if ($print) {
      $statistics = $this->statistic_calculate();
      echo "\e[32mTime Usage:\e[0m" . PHP_EOL;
      echo "  Started \t" . $statistics['time']['started_at'] . PHP_EOL;
      echo "  Finished \t" . $statistics['time']['finished_at'] . PHP_EOL;
      echo "\e[1m  Elapsed \t" . $statistics['time']['elapsed_times'] . "\e[0m" . PHP_EOL;
      echo PHP_EOL;
      echo "\e[32mMemory Usage:\e[0m" . PHP_EOL;
      echo "  Before \t" . $statistics['memory']['before_use'] . $statistics['memory']['unit'] . PHP_EOL;
      echo "  After \t" . $statistics['memory']['after_use'] . $statistics['memory']['unit'] . PHP_EOL;
      echo "\e[1m  Usage \t" . $statistics['memory']['use'] . $statistics['memory']['unit'] . "\e[0m"  . PHP_EOL;
      echo PHP_EOL;
      return $statistics;
    } else
      return $this;
  }

  /**
   * Counting and calculate statistic
   *
   * @return App\Traits\Statistics::statistic
   */
  public function statistic_calculate()
  {
    $this->statistics->add(
      "statistic.time.elapsed_secs",
      $this->statistics->get('statistic.time.finish') - $this->statistics->get('statistic.time.start')
    );
    $this->statistics->add(
      "statistic.time.elapsed_times",
      $this->getInterval($this->statistics->get('statistic.time.started_at'), $this->statistics->get('statistic.time.finish_at'))
    );
    $this->statistics->add(
      "statistic.memory.use",
      $this->statistics->get('statistic.memory.after_use') - $this->statistics->get('statistic.memory.before_use')
    );
    $this->statistics->add("statistic.memory.unit", "MB");
    return $this->statistics->get('statistic');
  }

  /**
   * Get interval from two dates
   *
   * @param datetime $datetimeFrom
   * @param datetime $datetimeTo
   * @param string $format
   * @return string
   *
   * @author SunilKmCharde
   * @link https://www.php.net/manual/en/function.date-diff.php#115065
   */
  protected function getInterval($datetimeFrom, $datetimeTo, $format = '%h Hours %i Minute %s Seconds')
  {
    // '%y Year %m Month %d Day %h Hours %i Minute %s Seconds' =>  1 Year 3 Month 14 Day 11 Hours 49 Minute 36 Seconds
    // '%y Year %m Month %d Day'                               =>  1 Year 3 Month 14 Days
    // '%m Month %d Day'                                       =>  3 Month 14 Day
    // '%d Day %h Hours'                                       =>  14 Day 11 Hours
    // '%d Day'                                                =>  14 Days
    // '%h Hours %i Minute %s Seconds'                         =>  11 Hours 49 Minute 36 Seconds
    // '%i Minute %s Seconds'                                  =>  49 Minute 36 Seconds
    // '%h Hours'                                              =>  11 Hours
    // '%a Days'                                               =>  468 Days
    $interval = date_diff(date_create($datetimeFrom), date_create($datetimeTo));
    return $interval->format($format);
  }
}
