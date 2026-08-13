<?php
$waf_allow_list = array (
  0 => '143.107.128.1-143.107.128.255',
  1 => '172.16.136.1-172.16.136.255',
);
return $waf->is_ip_in_array( $waf_allow_list );
