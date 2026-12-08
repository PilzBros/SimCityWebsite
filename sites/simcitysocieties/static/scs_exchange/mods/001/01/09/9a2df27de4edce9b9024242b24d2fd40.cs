// TGoalECorps.cs
// Modifed from TGoalWorkerCrew
//
// Copyright © 2007, Tilted Mill Entertainment.
// PROPRIETARY and CONFIDENTIAL
// 
// Author:    Joe Lavoine
// Date:      02/26/07      1:27 PM
//

using System;
using System.Collections;
using TMill.SC5M;
using BuildingScripts.Utilities;

namespace Scripts.Goals
{
    [Serializable]
    internal class TGoalECorps : TGoalRepairSim
    {
        private uint mNextRepairTime;

        public override void Init()
        {
            base.Init();

            mGoalData.PreSubgoalUpdate = true;
            mGoalData.PreAndPostCallDelay = 1000;
        }

        static DataID sTravelID;            // unique ID to identify goal with add/remove client
        private static DataID sTravelingText;
        private static DataID sActingText;
        private static DataID sGoingHomeText;

        private static float sLifetime;     // lifetime (in hours) of the worker
        private static float sWorkTime;     // time (in hours) crew spends working on a building

        private static int sDamageRepaired;   // damaged repaired by work crews, negative is good!
        private static int sRepairRadius;        

        static TGoalECorps()
        {
            sTravelID = new DataID("Work Crew");
            sTravelingText = new DataID("ECORPS_TRAVELING_TEXT");
            sActingText = new DataID("ECORPS_ACTING_TEXT");
            sGoingHomeText = new DataID("ECORPS_GOING_HOME_TEXT");

            sLifetime = 18;
            sWorkTime = 12;

            sDamageRepaired = -8;

            sRepairRadius = 40;
        }

        public override eGoalResult PreSubgoalUpdate()
        {
            if (IsVisuallyRepairingTarget())
            {
                if (mRepairTarget != null)
                {
                    uint curTime = Game.Instance().Time;
                    if (curTime >= mNextRepairTime)
                    {
                        mNextRepairTime = curTime + DisplayTimeControl.GetMillisecondsPerHour();
                        mRepairTarget.ModifyDamage(GetRepairAmount());
                        if (!mRepairTarget.Damaged)
                        {
                            mGoalData.SetNextGoal(null);
                            DoneRepairing();
                        }
                    }
                }
                return eGoalResult.kInProgress;
            }

            return base.PreSubgoalUpdate();
        }

        protected override DataID GetTravelID()
        {
            return sTravelID;
        }

        protected override CS_UnitBuilding GetRepairDestination()
        {
            CS_UnitBuilding buildingToRepair = null;
            CS_UnitBuilding nextBestBuildingToRepair = null;
            CS_UnitSim sim = (CS_UnitSim)mGoalData.Owner;

            CS_UnitBuildingList buildings =
                BuildingListUtilities.GetNearbyBuildings(sim, GetRepairRadius());            

            float shortestDistance = int.MaxValue;
            float nextBestDistance = int.MaxValue; // distance to the "next best" building (one already being repaired)           
            foreach (CS_UnitBuilding building in buildings)
            {
                if (!building.Damaged || building.GetIsOnFire())
                    continue;

                if (!sim.CanPathTo(building))
                    continue;

                float distance = building.DistanceTo(mGoalData.Owner);
                if (distance <= shortestDistance)                     
                {
                    if (building.GetNumClients(sTravelID) == 0)
                    {
                        shortestDistance = distance;
                        buildingToRepair = building;
                    }
                    else if (distance <= nextBestDistance)
                    {
                        nextBestDistance = distance;
                        nextBestBuildingToRepair = building;
                    }
                }                    
            }
            if (buildingToRepair == null)
                buildingToRepair = nextBestBuildingToRepair;

            return buildingToRepair;          
        }

        protected override void RepairStarted()
        {
            mNextRepairTime = Game.Instance().Time;
        }

        protected override uint GetRepairDuration()
        {
            return (uint) (sWorkTime * DisplayTimeControl.GetMillisecondsPerHour());
        }

        private int GetRepairAmount()
        {
            CS_UnitSim sim = (CS_UnitSim)mGoalData.Owner;
            return (int)(sDamageRepaired * (sim.GetSimModifier() + 100) / 100.0f);
        }

        protected override float GetLifespan()
        {
            return sLifetime;
        }

        protected override int GetRepairRadius()
        {
            return sRepairRadius;
        }

        protected override DataID GetActingText()
        {
            return sActingText;
        }

        protected override DataID GetGoingHomeText()
        {
            return sGoingHomeText;
        }

        protected override DataID GetTravelingText()
        {
            return sTravelingText;
        }

    }
}
